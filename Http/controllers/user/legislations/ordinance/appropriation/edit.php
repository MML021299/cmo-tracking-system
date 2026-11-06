<?php
// /controllers/ordinance/appropriation/edit.php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

// Set timezone
date_default_timezone_set('Asia/Manila');

$errors = [];

// Validate required fields
$requiredFields = ['id', 'order_number', 'date_received', 'particular'];
foreach ($requiredFields as $field) {
  if (empty($_POST[$field]) || trim($_POST[$field]) === '') {
    $errors[] = ucfirst(str_replace('_', ' ', $field)) . ' is required.';
  }
}

// If there are validation errors, return them
if (!empty($errors)) {
  http_response_code(400);
  echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
  exit();
}

$ordinanceId = $_POST['id'];
$newOrdinanceNo = strtoupper(trim($_POST['order_number']));

// Get the current record
$currentRecord = $db->query(
  "SELECT * FROM appropriation WHERE id = :id",
  ['id' => $ordinanceId]
)->findOrFail();

// Check if Ordinance No. has changed
$ordinanceNoChanged = ($newOrdinanceNo !== $currentRecord['order_number']);

// Check if the new order number already exists (excluding current record)
if ($ordinanceNoChanged) {
  try {
    $existingOrder = $db->query(
      "SELECT id FROM appropriation 
       WHERE order_number = :order_number 
       AND id != :current_id
       AND is_deleted = 0",
      [
        'order_number' => $newOrdinanceNo,
        'current_id' => $ordinanceId
      ]
    )->find();
    if ($existingOrder) {
      $errors[] = 'Order Number already exists';

      http_response_code(400);
      echo json_encode(['success' => false, 'message' => implode(' ', $errors)]);
      exit();
    }
  } catch (Exception $e) {
    error_log('Error checking order number existence: ' . $e->getMessage());
    // Continue with update if check fails, but log the error
  }
}

$currentFileName = $currentRecord['document_file'] ?? null;
$newFileName = null;

// Handle file operations
$uploadDir = base_path("public/uploads/legislations/ordinances/appropriation/");
if (!is_dir($uploadDir)) {
  mkdir($uploadDir, 0755, true);
}

// Check if a new file was uploaded
if (isset($_FILES['docFileUpdate']) && $_FILES['docFileUpdate']['error'] !== UPLOAD_ERR_NO_FILE) {
  $file = $_FILES['docFileUpdate'];

  // Check if file upload was successful
  if ($file['error'] === UPLOAD_ERR_OK) {
    // Validate file type
    $allowed = ['pdf'];
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (in_array($extension, $allowed)) {
      // Create safe filename based on ordinance number
      $cleanOrdinanceNo = preg_replace('/[^A-Z0-9_-]/', '', str_replace(' ', '_', $newOrdinanceNo));
      $newFileName = $cleanOrdinanceNo . '.' . $extension;

      $uploadPath = $uploadDir . $newFileName;

      // Delete old file if it exists
      if ($currentFileName && file_exists($uploadDir . $currentFileName)) {
        unlink($uploadDir . $currentFileName);
      }

      // Move uploaded file
      if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
        $errors[] = 'Failed to save uploaded file.';
        $newFileName = $currentFileName; // Keep old file if upload fails
      }
    } else {
      $errors[] = 'Only PDF files are allowed.';
      $newFileName = $currentFileName; // Keep old file on invalid type
    }
  } else {
    // File upload error, keep existing file
    $newFileName = $currentFileName;
  }
} else {
  // No new file uploaded
  if ($ordinanceNoChanged && $currentFileName) {
    // Ordinance No. changed but no new file uploaded - rename existing file
    $cleanOrdinanceNo = preg_replace('/[^A-Z0-9_-]/', '', str_replace(' ', '_', $newOrdinanceNo));
    $extension = pathinfo($currentFileName, PATHINFO_EXTENSION);
    $newFileName = $cleanOrdinanceNo . '.' . $extension;

    $oldFilePath = $uploadDir . $currentFileName;
    $newFilePath = $uploadDir . $newFileName;

    // Only rename if the new filename is different from the old one
    if ($newFileName !== $currentFileName && file_exists($oldFilePath)) {
      if (rename($oldFilePath, $newFilePath)) {
        // File renamed successfully
      } else {
        // Failed to rename, keep old filename
        $newFileName = $currentFileName;
        $errors[] = 'Failed to rename existing file.';
      }
    } else {
      // Filename is the same or file doesn't exist
      $newFileName = $currentFileName;
    }
  } else {
    // Ordinance No. not changed, keep existing file name
    $newFileName = $currentFileName;
  }
}

// Prepare update parameters
$updateParams = [
  'id' => $ordinanceId,
  'order_number' => $newOrdinanceNo,
  'particular'  => strtoupper(trim($_POST['particular'])),
  'date_received' => $_POST['date_received'],
  'comments' => isset($_POST['comments']) ? strtoupper(trim($_POST['comments'])) : '',
];

// Only include document_file if we have a value
if ($newFileName !== null) {
  $updateParams['document_file'] = $newFileName;
  $documentField = ', document_file = :document_file';
} else {
  $documentField = '';
}

// Execute the update query
try {
  $db->query(
    "UPDATE appropriation SET 
         order_number = :order_number, 
         date_received = :date_received, 
         particular = :particular,
         comments = :comments
         $documentField 
         WHERE id = :id",
    $updateParams
  );

  // Get the updated record
  $updatedRecord = $db->query(
    "SELECT * FROM appropriation WHERE id = :id",
    ['id' => $ordinanceId]
  )->find();

  // Return complete response with file URL
  $responseData = [
    'success' => true,
    'message' => 'Appropriation Ordinance updated successfully!',
    'data' => [
      'id' => $updatedRecord['id'],
      'order_number' => $updatedRecord['order_number'],
      'date_received' => $updatedRecord['date_received'],
      'particular' => $updatedRecord['particular'],
      'comments' => $updatedRecord['comments'] ?? '',
      'document_file' => $updatedRecord['document_file']
    ]
  ];

  // Add full file URL for immediate use
  if ($updatedRecord['document_file']) {
    $responseData['data']['file_url'] = '/uploads/legislations/ordinances/appropriation/' . $updatedRecord['document_file'];
  }

  echo json_encode($responseData);
} catch (Exception $e) {
  error_log('Error updating appropriation ordinance: ' . $e->getMessage());

  http_response_code(500);
  echo json_encode([
    'success' => false,
    'message' => 'Database error occurred. Please try again.',
    'debug' => $e->getMessage()
  ]);
}

exit();