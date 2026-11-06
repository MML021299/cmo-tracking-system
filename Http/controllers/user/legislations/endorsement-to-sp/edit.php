<?php
// /controllers/legislations/endorsement-to-sp/edit.php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

// Set timezone
date_default_timezone_set('Asia/Manila');

$errors = [];

// Validate required fields
$requiredFields = ['id', 'date', 'particular']; // Only id, date, and particular are required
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

$endorsementId = $_POST['id'];

// Get the current record to preserve existing times
$currentRecord = $db->query(
  "SELECT * FROM endorsement_to_sp WHERE id = :id",
  ['id' => $endorsementId]
)->findOrFail();

// Get times from existing records if they exist
$existingDateTime = $currentRecord['date'] ?? '';
$existingDateTime = '12:00 PM'; // Default time

// Extract time from existing date
if (strpos($existingDateTime, ' ') !== false) {
  $parts = explode(' ', $existingDateTime);
  if (count($parts) >= 3) {
    // Format: "2025-12-15 10:30 AM" or "2025-12-15 10:30"
    $timePart = $parts[1] . ' ' . ($parts[2] ?? '');
    if (preg_match('/\d{1,2}:\d{2}\s*(AM|PM)?/i', $timePart)) {
      $existingDateTime = trim($timePart);
    }
  }
}

// Combine new date with existing time
$newDateTime = $_POST['date'] . ' ' . $existingDateTime;

// Handle date_received (optional)
$newDateReceivedTime = '';
if (!empty($_POST['date_received'])) {
  $existingDateReceivedTime = $currentRecord['date_received'] ?? '';
  $existingDateReceivedTimeValue = '12:00 PM'; // Default time

  if (strpos($existingDateReceivedTime, ' ') !== false) {
    $parts = explode(' ', $existingDateReceivedTime);
    if (count($parts) >= 3) {
      $timePart = $parts[1] . ' ' . ($parts[2] ?? '');
      if (preg_match('/\d{1,2}:\d{2}\s*(AM|PM)?/i', $timePart)) {
        $existingDateReceivedTimeValue = trim($timePart);
      }
    }
  }
  $newDateReceivedTime = $_POST['date_received'] . ' ' . $existingDateReceivedTimeValue;
}

// Handle file operations
$uploadDir = base_path("public/uploads/legislations/endorsements/");
if (!is_dir($uploadDir)) {
  mkdir($uploadDir, 0755, true);
}

$currentFileName = $currentRecord['document_file'] ?? null;
$newFileName = $currentFileName; // Start with current filename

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
      // Generate unique filename based on timestamp
      $timestamp = time();
      $newFileName = $timestamp . '.' . $extension;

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
}

// Prepare update parameters
$updateParams = [
  'id' => $endorsementId,
  'date' => $newDateTime, // Store with preserved time
  'particular'  => strtoupper(trim($_POST['particular'])),
  'date_received' => $newDateReceivedTime, // Optional
  'remarks'     => !empty($_POST['remarks']) ? strtoupper(trim($_POST['remarks'])) : '',
  'document_file' => $newFileName
];

// Execute the update query
try {
  $db->query(
    "UPDATE endorsement_to_sp SET 
         date = :date, 
         particular = :particular,
         date_received = :date_received,
         remarks = :remarks,
         document_file = :document_file
         WHERE id = :id",
    $updateParams
  );

  // Get the updated record
  $updatedRecord = $db->query(
    "SELECT * FROM endorsement_to_sp WHERE id = :id",
    ['id' => $endorsementId]
  )->find();

  // Extract just the date parts for frontend display
  $dateParts = explode(' ', $updatedRecord['date']);
  $dateOnly = $dateParts[0]; // Get YYYY-MM-DD part

  $dateReceivedOnly = '';
  if (!empty($updatedRecord['date_received'])) {
    $dateReceivedParts = explode(' ', $updatedRecord['date_received']);
    $dateReceivedOnly = $dateReceivedParts[0]; // Get YYYY-MM-DD part
  }

  // Return complete response
  $responseData = [
    'success' => true,
    'message' => 'Endorsement updated successfully!',
    'data' => [
      'id' => $updatedRecord['id'],
      'date' => $dateOnly, // Return only date part to frontend
      'particular' => $updatedRecord['particular'],
      'date_received' => $dateReceivedOnly, // Return only date part to frontend
      'remarks' => $updatedRecord['remarks'],
      'document_file' => $updatedRecord['document_file']
    ]
  ];

  // Add full file URL for immediate use
  if ($updatedRecord['document_file']) {
    $responseData['data']['file_url'] = '/uploads/legislations/endorsements/' . $updatedRecord['document_file'];
  }

  // Also include any warnings/errors
  if (!empty($errors)) {
    $responseData['warnings'] = $errors;
  }

  echo json_encode($responseData);
} catch (Exception $e) {
  error_log('Error updating endorsement: ' . $e->getMessage());

  http_response_code(500);
  echo json_encode([
    'success' => false,
    'message' => 'Database error occurred. Please try again.',
    'debug' => $e->getMessage()
  ]);
}

exit();