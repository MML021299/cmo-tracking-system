<?php
// /controllers/legislations/endorsement-to-sp/store.php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

date_default_timezone_set('Asia/Manila');

$errors = [];
$uploadedFileName = null;

// Validate required fields
$requiredFields = ['date', 'particular']; // Only date and particular are required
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

// Handle file upload
if (!empty($_FILES['docFileCreate']) && $_FILES['docFileCreate']['name'] !== '') {
  $file = $_FILES['docFileCreate'];
  $allowed = ['pdf'];
  $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

  if ($file['error'] === UPLOAD_ERR_OK) {
    if (in_array($extension, $allowed)) {
      // Generate unique filename based on timestamp
      $timestamp = time();
      $newFileName = $timestamp . '.' . $extension;

      $uploadPath = base_path("public/uploads/legislations/endorsements/" . $newFileName);

      // Ensure upload directory exists
      $uploadDir = base_path("public/uploads/legislations/endorsements/");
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
  // Get current time in 12-hour format with AM/PM
  $currentTime = date('h:i A'); // e.g., "10:30 AM"

  // Combine dates with current time
  $dateWithTime = $_POST['date'] . ' ' . $currentTime; // e.g., "2025-12-15 10:30 AM"

  // Handle date_received (optional)
  $dateReceivedWithTime = '';
  if (!empty($_POST['date_received'])) {
    $dateReceivedWithTime = $_POST['date_received'] . ' ' . $currentTime;
  }

  // Insert the new record with both dates
  $db->query(
    "INSERT INTO endorsement_to_sp (date, particular, date_received, remarks, document_file)
         VALUES (:date, :particular, :date_received, :remarks, :document_file)",
    [
      'date' => $dateWithTime, // Store with time
      'particular'  => strtoupper(trim($_POST['particular'])),
      'date_received' => $dateReceivedWithTime, // Optional
      'remarks'     => !empty($_POST['remarks']) ? strtoupper(trim($_POST['remarks'])) : '',
      'document_file' => $uploadedFileName
    ]
  );

  // Get the last inserted ID
  $newId = $db->lastInsertId();

  // Get the created record
  $newRecord = $db->query(
    "SELECT * FROM endorsement_to_sp WHERE id = :id",
    ['id' => $newId]
  )->find();

  // Extract just the date parts for frontend display
  $dateParts = explode(' ', $newRecord['date']);
  $dateOnly = $dateParts[0]; // Get YYYY-MM-DD part

  $dateReceivedOnly = '';
  if (!empty($newRecord['date_received'])) {
    $dateReceivedParts = explode(' ', $newRecord['date_received']);
    $dateReceivedOnly = $dateReceivedParts[0]; // Get YYYY-MM-DD part
  }

  // Prepare response data
  $responseData = [
    'success' => true,
    'message' => 'Endorsement created successfully!',
    'data' => [
      'id' => $newRecord['id'],
      'date' => $dateOnly, // Return only date part to frontend
      'particular' => $newRecord['particular'],
      'date_received' => $dateReceivedOnly, // Return only date part to frontend
      'remarks' => $newRecord['remarks'],
      'document_file' => $newRecord['document_file']
    ]
  ];

  // Add full file URL for immediate use
  if ($newRecord['document_file']) {
    $responseData['data']['file_url'] = '/uploads/legislations/endorsements/' . $newRecord['document_file'];
  }

  // Return JSON response
  header('Content-Type: application/json');
  echo json_encode($responseData);
} catch (Exception $e) {
  error_log('Error creating endorsement: ' . $e->getMessage());

  http_response_code(500);
  echo json_encode([
    'success' => false,
    'message' => 'Database error occurred. Please try again.',
    'debug' => $e->getMessage()
  ]);
}

exit();