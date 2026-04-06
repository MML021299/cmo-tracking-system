<?php
// /controllers/legislations/agreements/store.php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

date_default_timezone_set('Asia/Manila');

$currentDateTime = date('Y-m-d h:i A');

$errors = [];
$uploadedFileName = null;

// Validate required fields
$requiredFields = ['agreements', 'category', 'date_signed'];
foreach ($requiredFields as $field) {
  if (empty($_POST[$field]) || trim($_POST[$field]) === '') {
    $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
  }
}

// Disable for now
// // Validate file is uploaded
// if (empty($_FILES['docFileCreate']) || $_FILES['docFileCreate']['error'] === UPLOAD_ERR_NO_FILE) {
//   $errors[] = 'PDF file is required.';
// }

// If there are validation errors, return them
if (!empty($errors)) {
  http_response_code(400);
  echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
  exit();
}

// Handle file upload
if (!empty($_FILES['docFileCreate']) && $_FILES['docFileCreate']['name'] !== '') {
  $file = $_FILES['docFileCreate'];
  $allowed = ['pdf'];
  $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

  if ($file['error'] === UPLOAD_ERR_OK) {
    if (in_array($extension, $allowed)) {
      // Clean the Agreements text for filename
      $cleanAgreement = preg_replace('/[^A-Z0-9_-]/', '', str_replace(' ', '_', strtoupper($_POST['agreements'])));
      $newFileName = $cleanAgreement . '.' . $extension;

      $uploadPath = base_path("public/uploads/legislations/agreements/" . $newFileName);

      // Ensure upload directory exists
      $uploadDir = base_path("public/uploads/legislations/agreements/");
      if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
      }

      if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        $uploadedFileName = $newFileName;
      } else {
        $errors[] = 'Failed to save uploaded file.';
      }
    } else {
      $errors[] = 'Only PDF files are allowed.';
    }
  } else {
    $errors[] = 'File upload error: ' . $file['error'];
  }
} else {
  $uploadedFileName = '';
}

// If there are file upload errors, return them
if (!empty($errors)) {
  http_response_code(400);
  echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
  exit();
}

try {
  // Insert the new record
  $db->query(
    "INSERT INTO agreements (agreements, category, date_signed, comments, document_file)
         VALUES (:agreements, :category, :date_signed, :comments, :document_file)",
    [
      'agreements' => strtoupper(trim($_POST['agreements'])),
      'category' => $_POST['category'],
      'date_signed' => $_POST['date_signed'],
      'comments' => strtoupper(trim($_POST['comments'] ?? '')),
      'document_file' => $uploadedFileName
    ]
  );

  // Get the last inserted ID
  $newId = $db->lastInsertId();

  // Get the created record
  $newRecord = $db->query(
    "SELECT * FROM agreements WHERE id = :id",
    ['id' => $newId]
  )->find();

  // Prepare response data
  $responseData = [
    'success' => true,
    'message' => 'Agreement created successfully!',
    'data' => [
      'id' => $newRecord['id'],
      'agreements' => $newRecord['agreements'],
      'category' => $newRecord['category'],
      'date_signed' => $newRecord['date_signed'],
      'comments' => $newRecord['comments'],
      'document_file' => $newRecord['document_file']
    ]
  ];

  // Add full file URL for immediate use - WITHOUT cache buster
  if ($newRecord['document_file']) {
    $responseData['data']['file_url'] = '/uploads/legislations/agreements/' . $newRecord['document_file'];
  }

  // Return JSON response
  header('Content-Type: application/json');
  echo json_encode($responseData);
} catch (Exception $e) {
  error_log('Error creating agreement: ' . $e->getMessage());

  http_response_code(500);
  echo json_encode([
    'success' => false,
    'message' => 'Database error occurred. Please try again.',
    'debug' => $e->getMessage()
  ]);
}

exit();