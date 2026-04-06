<?php
// /controllers/legislations/agreements/edit.php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

// Set timezone
date_default_timezone_set('Asia/Manila');

$errors = [];

// Validate required fields
$requiredFields = ['id', 'agreements', 'category', 'date_signed'];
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

$agreementId = $_POST['id'];
$newAgreementText = strtoupper(trim($_POST['agreements']));
$category = $_POST['category'];

// Get the current record
$currentRecord = $db->query(
  "SELECT * FROM agreements WHERE id = :id",
  ['id' => $agreementId]
)->findOrFail();

$currentFileName = $currentRecord['document_file'] ?? null;
$newFileName = $currentFileName; // Start with current filename

// Check if Agreements text has changed
$agreementChanged = ($newAgreementText !== $currentRecord['agreements']);

// Handle file operations
$uploadDir = base_path("public/uploads/legislations/agreements/");
if (!is_dir($uploadDir)) {
  mkdir($uploadDir, 0755, true);
}

// Check if a new file was uploaded
$fileUploaded = false;
if (isset($_FILES['docFileUpdate']) && $_FILES['docFileUpdate']['error'] !== UPLOAD_ERR_NO_FILE) {
  $file = $_FILES['docFileUpdate'];

  // Check if file upload was successful
  if ($file['error'] === UPLOAD_ERR_OK) {
    // Validate file type
    $allowed = ['pdf'];
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if (in_array($extension, $allowed)) {
      // Create safe filename based on Agreements text
      $cleanAgreement = preg_replace('/[^A-Z0-9_-]/', '', str_replace(' ', '_', $newAgreementText));
      $newFileName = $cleanAgreement . '.' . $extension;

      $uploadPath = $uploadDir . $newFileName;

      // Delete old file if it exists
      if ($currentFileName && file_exists($uploadDir . $currentFileName)) {
        unlink($uploadDir . $currentFileName);
      }

      // Move uploaded file
      if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
        $fileUploaded = true;
      } else {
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
} elseif ($agreementChanged && $currentFileName) {
  // No new file uploaded, but Agreements text changed - rename existing file
  $cleanAgreement = preg_replace('/[^A-Z0-9_-]/', '', str_replace(' ', '_', $newAgreementText));
  $extension = pathinfo($currentFileName, PATHINFO_EXTENSION);
  $newFileName = $cleanAgreement . '.' . $extension;

  $oldFilePath = $uploadDir . $currentFileName;
  $newFilePath = $uploadDir . $newFileName;

  // Only rename if the new filename is different from the old one and old file exists
  if ($newFileName !== $currentFileName && file_exists($oldFilePath)) {
    // Check if new filename already exists
    if (file_exists($newFilePath)) {
      // If new filename already exists, keep old filename
      $newFileName = $currentFileName;
      $errors[] = 'File with new name already exists.';
    } elseif (rename($oldFilePath, $newFilePath)) {
      // File renamed successfully
      $fileUploaded = true;
    } else {
      // Failed to rename, keep old filename
      $newFileName = $currentFileName;
      $errors[] = 'Failed to rename existing file.';
    }
  }
}

// Prepare update parameters - ALWAYS include document_file
$updateParams = [
  'id' => $agreementId,
  'agreements' => $newAgreementText,
  'category' => $category,
  'date_signed' => $_POST['date_signed'],
  'comments' => !empty($_POST['comments']) ? strtoupper(trim($_POST['comments'])) : '',
  'document_file' => $newFileName // Always include document_file
];

// Execute the update query
try {
  $db->query(
    "UPDATE agreements SET 
         agreements = :agreements,
         category = :category, 
         date_signed = :date_signed,
         comments = :comments,
         document_file = :document_file 
         WHERE id = :id",
    $updateParams
  );

  // Get the updated record with fresh data
  $updatedRecord = $db->query(
    "SELECT * FROM agreements WHERE id = :id",
    ['id' => $agreementId]
  )->find();

  // Return complete response with file URL - NO CACHE BUSTER
  $responseData = [
    'success' => true,
    'message' => 'Agreement updated successfully!',
    'data' => [
      'id' => $updatedRecord['id'],
      'agreements' => $updatedRecord['agreements'],
      'category' => $updatedRecord['category'],
      'date_signed' => $updatedRecord['date_signed'],
      'comments' => $updatedRecord['comments'],
      'document_file' => $updatedRecord['document_file']
    ]
  ];

  // Add full file URL for immediate use - WITHOUT cache buster
  if ($updatedRecord['document_file']) {
    $responseData['data']['file_url'] = '/uploads/legislations/agreements/' . $updatedRecord['document_file'];
  }

  // Also include any warnings/errors
  if (!empty($errors)) {
    $responseData['warnings'] = $errors;
  }

  echo json_encode($responseData);
} catch (Exception $e) {
  error_log('Error updating agreement: ' . $e->getMessage());

  http_response_code(500);
  echo json_encode([
    'success' => false,
    'message' => 'Database error occurred. Please try again.',
    'debug' => $e->getMessage()
  ]);
}

exit();