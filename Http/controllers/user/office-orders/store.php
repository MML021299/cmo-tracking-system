<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

date_default_timezone_set('Asia/Manila');

$currentDateTime = date('Y-m-d h:i A');

$errors = [];
$uploadedFileName = null;

// Validate required fields
$requiredFields = ['orderNumber', 'dateSigned', 'particular', 'office'];
foreach ($requiredFields as $field) {
  if (empty($_POST[$field]) || trim($_POST[$field]) === '') {
    $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
  }
}

// Validate file is uploaded
if (empty($_FILES['docFileCreate']) || $_FILES['docFileCreate']['error'] === UPLOAD_ERR_NO_FILE) {
  $errors[] = 'PDF file is required.';
}

// If there are validation errors, return them
if (!empty($errors)) {
  http_response_code(400);
  echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
  exit();
}

// Clean and format order number
$orderNumber = strtoupper(trim($_POST['orderNumber']));

// Check if order number already exists
try {
  $existingOrder = $db->query(
    "SELECT id FROM office_orders WHERE order_number = :order_number AND is_deleted = 0",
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
if (!empty($_FILES['docFileCreate'])) {
  $file = $_FILES['docFileCreate'];
  $allowed = ['pdf'];
  $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

  if ($file['error'] === UPLOAD_ERR_OK) {
    if (in_array($extension, $allowed)) {
      // Clean the order number for filename
      $cleanOrderNumber = preg_replace('/[^A-Z0-9_-]/', '', str_replace(' ', '_', $orderNumber));
      $newFileName = $cleanOrderNumber . '.' . $extension;

      $uploadPath = base_path("public/uploads/office_orders/" . $newFileName);

      // Ensure upload directory exists
      $uploadDir = base_path("public/uploads/office_orders/");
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
}

// If there are file upload errors, return them
if (!empty($errors)) {
  http_response_code(400);
  echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
  exit();
}

try {
  // Insert the new record with comment field
  $db->query(
    "INSERT INTO office_orders (order_number, particular, office, date_signed, document_file, comment)
         VALUES (:order_number, :particular, :office, :date_signed, :document_file, :comment)",
    [
      'order_number' => $orderNumber,
      'particular'  => strtoupper(trim($_POST['particular'])),
      'office'      => strtoupper(trim($_POST['office'])),
      'date_signed' => $_POST['dateSigned'],
      'document_file' => $uploadedFileName,
      'comment' => isset($_POST['comment']) ? strtoupper(trim($_POST['comment'])) : null
    ]
  );

  // Get the last inserted ID
  $newId = $db->lastInsertId();

  // Get the created record
  $newRecord = $db->query(
    "SELECT * FROM office_orders WHERE id = :id",
    ['id' => $newId]
  )->find();

  // Prepare response data
  $responseData = [
    'success' => true,
    'message' => 'Office order created successfully!',
    'data' => [
      'id' => $newRecord['id'],
      'order_number' => $newRecord['order_number'],
      'office' => $newRecord['office'],
      'date_signed' => $newRecord['date_signed'],
      'particular' => $newRecord['particular'],
      'document_file' => $newRecord['document_file'],
      'comment' => $newRecord['comment']
    ]
  ];

  // Add full file URL for immediate use
  if ($newRecord['document_file']) {
    $responseData['data']['file_url'] = '/uploads/office_orders/' . $newRecord['document_file'];
  }

  // Return JSON response
  header('Content-Type: application/json');
  echo json_encode($responseData);
} catch (Exception $e) {
  error_log('Error creating office order: ' . $e->getMessage());

  http_response_code(500);
  echo json_encode([
    'success' => false,
    'message' => 'Database error occurred. Please try again.',
    'debug' => $e->getMessage()
  ]);
}

exit();