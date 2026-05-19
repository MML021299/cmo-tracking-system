<?php
// communication-create.php
use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

date_default_timezone_set('Asia/Manila');

$currentDateTime = date('Y-m-d h:i A');

// Debug: Log received data
error_log("Create form data received: " . print_r($_POST, true));

// Validate required fields
// $requiredFields = ['date', 'time', 'received_by', 'reference_code', 'document', 'office', 'particular'];
$requiredFields = ['date', 'particular'];
$errors = [];

foreach ($requiredFields as $field) {
  if (empty($_POST[$field])) {
    $errors[] = "Field '$field' is required";
  }
}

if (!empty($errors)) {
  http_response_code(400);
  header('Content-Type: application/json');
  echo json_encode(['success' => false, 'errors' => $errors]);
  exit;
}

try {
  // Combine date and time
  $dateTime = $_POST['date'] . ' ' . strtoupper($_POST['time']);

  // Get user info
  $user = $db->query("SELECT first_name, last_name FROM users WHERE id = :id", [
    'id' => $_SESSION['user']['user_id'] ?? $_SESSION['user']['id'] ?? 0
  ])->get();

  $user_name = !empty($user) ? strtoupper($user[0]['first_name'] . ' ' . $user[0]['last_name']) : 'Unknown';
  $user_id = $_SESSION['user']['user_id'] ?? $_SESSION['user']['id'] ?? 0;

  // Insert into communication table
  $db->query(
    "INSERT INTO communication (date_created, receiver, reference_code, document_type, office, particular, file_copy, action_taken, comment, user, user_id, is_deleted) 
        VALUES (:date_created, :receiver, :reference_code, :document_type, :office, :particular, :file_copy, :action_taken, :comment, :user, :user_id, :is_deleted)",
    [
      'date_created' => $dateTime,
      'receiver' => strtoupper($_POST['received_by']),
      'reference_code' => strtoupper($_POST['reference_code']),
      'document_type' => strtoupper($_POST['document']),
      'office' => strtoupper($_POST['office']),
      'particular' => strtoupper($_POST['particular']),
      'file_copy' => isset($_POST['file_copy']) ? (int)$_POST['file_copy'] : 0,
      'action_taken' => 'RECORDED',
      'comment' => strtoupper($_POST['comment'] ?? ''),
      'user' => $user_name,
      'user_id' => $user_id,
      'is_deleted' => 0
    ]
  );

  $newId = $db->lastInsertId();

  // Insert into history table WITH PROCESSING TIME as '-----' (first history record)
  $db->query(
    "INSERT INTO history (date_processed, action_taken, received_by, document_type, reference_code, office, comment, time_processed, processing_time, user, communication_id) 
        VALUES (:date_processed, :action_taken, :received_by, :document_type, :reference_code, :office, :comment, :time_processed, :processing_time, :user, :communication_id)",
    [
      'date_processed' => $_POST['date'],
      'received_by' => strtoupper($_POST['received_by']),
      'document_type' => strtoupper($_POST['document']),
      'reference_code' => strtoupper($_POST['reference_code']),
      'office' => strtoupper($_POST['office']),
      'action_taken' => 'RECORDED',
      'comment' => strtoupper($_POST['comment'] ?? ''),
      'time_processed' => strtoupper($_POST['time']),
      'processing_time' => '-----', // First history record has no processing time
      'user' => $user_name,
      'communication_id' => $newId
    ]
  );

  // Return success response
  header('Content-Type: application/json');
  echo json_encode([
    'success' => true,
    'message' => 'Item created successfully!',
    'id' => $newId,
    'file_copy' => isset($_POST['file_copy']) ? (int)$_POST['file_copy'] : 0
  ]);
} catch (Exception $e) {
  // Log the error
  error_log("Create error: " . $e->getMessage());

  // Return error response
  http_response_code(500);
  header('Content-Type: application/json');
  echo json_encode([
    'success' => false,
    'message' => 'Database error occurred. Please try again.'
  ]);
}

exit;