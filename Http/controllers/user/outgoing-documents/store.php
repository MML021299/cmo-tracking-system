<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

date_default_timezone_set('Asia/Manila');

$currentDateTime = date('Y-m-d h:i A');

$errors = [];
$uploadedFileName = null;

// Validate required fields
$requiredFields = ['date', 'addressee', 'officeAgency', 'particular'];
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

// Handle file upload
if (!empty($_FILES['docFileCreate'])) {
  $file = $_FILES['docFileCreate'];
  $allowed = ['pdf'];
  $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

  if ($file['error'] === UPLOAD_ERR_OK) {
    if (in_array($extension, $allowed)) {
      // Create a safe filename based on addressee and date
      $cleanAddressee = preg_replace('/[^A-Z0-9_-]/', '', str_replace(' ', '_', strtoupper($_POST['addressee'])));
      $date = date('Ymd', strtotime($_POST['date']));
      $newFileName = $date . '_' . $cleanAddressee . '.' . $extension;

      $uploadPath = base_path("public/uploads/outgoing_documents/" . $newFileName);

      // Ensure upload directory exists
      $uploadDir = base_path("public/uploads/outgoing_documents/");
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
    "INSERT INTO outgoing_documents (date, addressee, office, iso_number, particular, cmo_personnel, action_updates, document_file, comment)
         VALUES (:date, :addressee, :office, :iso_number, :particular, :cmo_personnel, :action_updates, :document_file, :comment)",
    [
      'date' => $_POST['date'],
      'addressee' => strtoupper(trim($_POST['addressee'])),
      'office' => strtoupper(trim($_POST['officeAgency'])),
      'iso_number' => isset($_POST['isoNumber']) ? strtoupper(trim($_POST['isoNumber'])) : null,
      'particular' => strtoupper(trim($_POST['particular'])),
      'cmo_personnel' => isset($_POST['cmoPersonnel']) ? strtoupper(trim($_POST['cmoPersonnel'])) : null,
      'action_updates' => isset($_POST['actionUpdates']) ? strtoupper(trim($_POST['actionUpdates'])) : null,
      'document_file' => $uploadedFileName,
      'comment' => isset($_POST['comment']) ? strtoupper(trim($_POST['comment'])) : null
    ]
  );

  // Get the last inserted ID
  $newId = $db->lastInsertId();

  // Get the created record
  $newRecord = $db->query(
    "SELECT * FROM outgoing_documents WHERE id = :id",
    ['id' => $newId]
  )->find();

  // Prepare response data
  $responseData = [
    'success' => true,
    'message' => 'Outgoing document created successfully!',
    'data' => $newRecord
  ];

  // Add full file URL for immediate use
  if ($newRecord['document_file']) {
    $responseData['data']['file_url'] = '/uploads/outgoing_documents/' . $newRecord['document_file'];
  }

  // Return JSON response
  header('Content-Type: application/json');
  echo json_encode($responseData);
} catch (Exception $e) {
  error_log('Error creating outgoing document: ' . $e->getMessage());

  http_response_code(500);
  echo json_encode([
    'success' => false,
    'message' => 'Database error occurred. Please try again.',
    'debug' => $e->getMessage()
  ]);
}

exit();