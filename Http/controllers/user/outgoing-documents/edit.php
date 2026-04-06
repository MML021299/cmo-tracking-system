<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

// Set timezone
date_default_timezone_set('Asia/Manila');

$errors = [];

// Validate required fields
$requiredFields = ['id', 'date', 'addressee', 'officeAgency', 'particular'];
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

$documentId = $_POST['id'];

// Get the current record
$currentRecord = $db->query(
  "SELECT * FROM outgoing_documents WHERE id = :id",
  ['id' => $documentId]
)->findOrFail();

$currentFileName = $currentRecord['document_file'] ?? null;
$newFileName = null;

// Handle file operations
$uploadDir = base_path("public/uploads/outgoing_documents/");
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
      // Create safe filename based on addressee and date
      $cleanAddressee = preg_replace('/[^A-Z0-9_-]/', '', str_replace(' ', '_', strtoupper($_POST['addressee'])));
      $date = date('Ymd', strtotime($_POST['date']));
      $newFileName = $date . '_' . $cleanAddressee . '.' . $extension;

      $uploadPath = $uploadDir . $newFileName;

      // Delete old file if it exists
      if ($currentFileName && file_exists($uploadDir . $currentFileName)) {
        unlink($uploadDir . $currentFileName);
      }

      // Move uploaded file
      if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
        $errors[] = 'Failed to save uploaded file.';
        $newFileName = $currentFileName;
      }
    } else {
      $errors[] = 'Only PDF files are allowed.';
      $newFileName = $currentFileName;
    }
  } else {
    // File upload error, keep existing file
    $newFileName = $currentFileName;
  }
} else {
  // No new file uploaded, check if addressee or date changed
  $addresseeChanged = (strtoupper(trim($_POST['addressee'])) !== $currentRecord['addressee']);
  $dateChanged = ($_POST['date'] !== $currentRecord['date']);

  if (($addresseeChanged || $dateChanged) && $currentFileName) {
    // Addressee or date changed but no new file uploaded - rename existing file
    $cleanAddressee = preg_replace('/[^A-Z0-9_-]/', '', str_replace(' ', '_', strtoupper($_POST['addressee'])));
    $date = date('Ymd', strtotime($_POST['date']));
    $extension = pathinfo($currentFileName, PATHINFO_EXTENSION);
    $newFileName = $date . '_' . $cleanAddressee . '.' . $extension;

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
    // No changes to addressee or date, keep existing file name
    $newFileName = $currentFileName;
  }
}

// Prepare update parameters
$updateParams = [
  'id' => $documentId,
  'date' => $_POST['date'],
  'addressee' => strtoupper(trim($_POST['addressee'])),
  'office' => strtoupper(trim($_POST['officeAgency'])),
  'iso_number' => isset($_POST['isoNumber']) ? strtoupper(trim($_POST['isoNumber'])) : null,
  'particular' => strtoupper(trim($_POST['particular'])),
  'cmo_personnel' => isset($_POST['cmoPersonnel']) ? strtoupper(trim($_POST['cmoPersonnel'])) : null,
  'action_updates' => isset($_POST['actionUpdates']) ? strtoupper(trim($_POST['actionUpdates'])) : null,
  'comment' => isset($_POST['comment']) ? strtoupper(trim($_POST['comment'])) : null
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
    "UPDATE outgoing_documents SET 
         date = :date, 
         addressee = :addressee,
         office = :office,
         iso_number = :iso_number,
         particular = :particular,
         cmo_personnel = :cmo_personnel,
         action_updates = :action_updates,
         comment = :comment
         $documentField 
         WHERE id = :id",
    $updateParams
  );

  // Get the updated record
  $updatedRecord = $db->query(
    "SELECT * FROM outgoing_documents WHERE id = :id",
    ['id' => $documentId]
  )->find();

  // Return complete response with file URL
  $responseData = [
    'success' => true,
    'message' => 'Outgoing document updated successfully!',
    'data' => $updatedRecord
  ];

  // Add full file URL for immediate use
  if ($updatedRecord['document_file']) {
    $responseData['data']['file_url'] = '/uploads/outgoing_documents/' . $updatedRecord['document_file'];
  }

  echo json_encode($responseData);
} catch (Exception $e) {
  error_log('Error updating outgoing document: ' . $e->getMessage());

  http_response_code(500);
  echo json_encode([
    'success' => false,
    'message' => 'Database error occurred. Please try again.',
    'debug' => $e->getMessage()
  ]);
}

exit();