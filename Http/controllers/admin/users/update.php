<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

header('Content-Type: application/json');

$currentUserId = (int) ($_SESSION['user']['user_id'] ?? 0);

// Get POST data
$id = (int) ($_POST['id'] ?? 0);
$firstName = trim($_POST['first_name'] ?? '');
$lastName = trim($_POST['last_name'] ?? '');
$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

$errors = [];

// Validation - same rules as the registration form
if ($id <= 0) {
  $errors[] = 'Invalid user.';
}

if ($firstName === '') {
  $errors[] = 'First name is required.';
} elseif (strlen($firstName) > 50) {
  $errors[] = 'First name is too long (max 50 characters).';
}

if ($lastName === '') {
  $errors[] = 'Last name is required.';
} elseif (strlen($lastName) > 50) {
  $errors[] = 'Last name is too long (max 50 characters).';
}

if ($username === '') {
  $errors[] = 'Username is required.';
} elseif (strlen($username) < 3) {
  $errors[] = 'Username must be at least 3 characters.';
} elseif (strlen($username) > 30) {
  $errors[] = 'Username is too long (max 30 characters).';
}

// Only validate the password if the admin typed a new one
if ($password !== '') {
  if (strlen($password) < 8) {
    $errors[] = 'Password must be at least 8 characters long.';
  } elseif (strlen($password) > 72) {
    // bcrypt only uses the first 72 bytes
    $errors[] = 'Password is too long (max 72 characters).';
  }
}

if (!empty($errors)) {
  http_response_code(422);
  echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
  exit;
}

try {
  // Make sure the user exists
  $user = $db->query("SELECT id, is_active FROM users WHERE id = :id", [
    'id' => $id
  ])->find();

  if (!$user) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'User not found.']);
    exit;
  }

  // Username must be unique (excluding this user)
  $existing = $db->query("SELECT id FROM users WHERE username = :username AND id != :id", [
    'username' => $username,
    'id' => $id
  ])->find();

  if ($existing) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'Username already exists.']);
    exit;
  }

  // If is_active was not sent (disabled field in the modal), keep the current value
  $isActive = isset($_POST['is_active']) ? (int) ($_POST['is_active'] == 1) : (int) $user['is_active'];

  // Prevent an admin from locking themselves out
  if ($id === $currentUserId && $isActive !== 1) {
    http_response_code(422);
    echo json_encode(['success' => false, 'message' => 'You cannot deactivate your own account.']);
    exit;
  }

  $params = [
    'id' => $id,
    'first_name' => $firstName,
    'last_name' => $lastName,
    'username' => $username,
    'is_active' => $isActive,
  ];

  // Only touch the password column when a new password was provided
  $passwordField = '';
  if ($password !== '') {
    $params['password'] = password_hash($password, PASSWORD_BCRYPT);
    $passwordField = ', password = :password';
  }

  $db->query(
    "UPDATE users SET
        first_name = :first_name,
        last_name = :last_name,
        username = :username,
        is_active = :is_active
        $passwordField
     WHERE id = :id",
    $params
  );

  // Keep the session in sync if the admin edited their own username
  if ($id === $currentUserId) {
    $_SESSION['user']['username'] = $username;
  }

  echo json_encode([
    'success' => true,
    'message' => 'User updated successfully!',
    'data' => [
      'id' => $id,
      'first_name' => $firstName,
      'last_name' => $lastName,
      'username' => $username,
      'is_active' => $isActive,
    ]
  ]);
} catch (Exception $e) {
  error_log('Error updating user: ' . $e->getMessage());

  http_response_code(500);
  echo json_encode([
    'success' => false,
    'message' => 'Database error occurred. Please try again.'
  ]);
}

exit;