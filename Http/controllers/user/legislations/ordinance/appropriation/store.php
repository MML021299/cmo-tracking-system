<?php
// /controllers/ordinance/appropriation/store.php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

date_default_timezone_set('Asia/Manila');

$currentDateTime = date('Y-m-d h:i A');

$errors = [];
$uploadedFileName = null;

// Validate required fields
$requiredFields = ['order_number', 'date_received', 'particular'];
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

// Clean and format order number
$orderNumber = strtoupper(trim($_POST['order_number']));

// Check if order number already exists
try {
  $existingOrder = $db->query(
    "SELECT id FROM appropriation WHERE order_number = :order_number AND is_deleted = 0",
    ['order_number' => $orderNumber]
  )->find();

  if ($existingOrder) {
    $errors[] = 'Order Number already exists';

    http_response_code(400);
    echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
    exit();
  }
} catch (Exception $e) {
  error_log('Error checking order number existence: ' . $e->getMessage());
  // Continue with creation if check fails, but log the error
}

// Handle file upload
if (!empty($_FILES['docFileCreate']) && $_FILES['docFileCreate']['name'] !== '') {
  $file = $_FILES['docFileCreate'];
  $allowed = ['pdf'];
  $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

  if ($file['error'] === UPLOAD_ERR_OK) {
    if (in_array($extension, $allowed)) {
      // Clean the ordinance number for filename - preserve dashes
      $cleanOrdinanceNo = preg_replace('/[^A-Z0-9_-]/', '', str_replace(' ', '_', $orderNumber));
      $newFileName = $cleanOrdinanceNo . '.' . $extension;

      $uploadPath = base_path("public/uploads/legislations/ordinances/appropriation/" . $newFileName);

      // Ensure upload directory exists
      $uploadDir = base_path("public/uploads/legislations/ordinances/appropriation/");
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
    "INSERT INTO appropriation (order_number, particular, date_received, comments, document_file)
         VALUES (:order_number, :particular, :date_received, :comments, :document_file)",
    [
      'order_number' => $orderNumber,
      'particular'  => strtoupper(trim($_POST['particular'])),
      'date_received' => $_POST['date_received'],
      'comments' => isset($_POST['comments']) ? strtoupper(trim($_POST['comments'])) : '',
      'document_file' => $uploadedFileName
    ]
  );

  // Get the last inserted ID
  $newId = $db->lastInsertId();

  // Get the created record
  $newRecord = $db->query(
    "SELECT * FROM appropriation WHERE id = :id",
    ['id' => $newId]
  )->find();

  // Prepare response data
  $responseData = [
    'success' => true,
    'message' => 'Appropriation Ordinance created successfully!',
    'data' => [
      'id' => $newRecord['id'],
      'order_number' => $newRecord['order_number'],
      'date_received' => $newRecord['date_received'],
      'particular' => $newRecord['particular'],
      'comments' => $newRecord['comments'] ?? '',
      'document_file' => $newRecord['document_file']
    ]
  ];

  // Add full file URL for immediate use
  if ($newRecord['document_file']) {
    $responseData['data']['file_url'] = '/uploads/legislations/ordinances/appropriation/' . $newRecord['document_file'];
  }

  // Return JSON response
  header('Content-Type: application/json');
  echo json_encode($responseData);
} catch (Exception $e) {
  error_log('Error creating appropriation ordinance: ' . $e->getMessage());

  http_response_code(500);
  echo json_encode([
    'success' => false,
    'message' => 'Database error occurred. Please try again.',
    'debug' => $e->getMessage()
  ]);
}

exit();