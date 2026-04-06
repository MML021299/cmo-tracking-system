<?php
// incoming-received-document-update.php
use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

date_default_timezone_set('Asia/Manila');

$currentDateTime = date('Y-m-d H:i:s');

$errors = [];

// Validate required fields
$requiredFields = ['id', 'date_received', 'reference_code_incoming', 'subject'];
foreach ($requiredFields as $field) {
  if (empty($_POST[$field]) || trim($_POST[$field]) === '') {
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
  $documentId = $_POST['id'];

  // Get the current record
  $currentRecord = $db->query(
    "SELECT * FROM incoming_received_documents WHERE id = :id",
    ['id' => $documentId]
  )->findOrFail();

  // Check if reference number has changed
  $newRefNo = strtoupper(trim($_POST['reference_code_incoming']));
  $refNoChanged = ($newRefNo !== $currentRecord['reference_code_incoming']);

  // Check if the new reference number already exists (excluding current record)
  if ($refNoChanged) {
    $existingDoc = $db->query(
      "SELECT id FROM incoming_received_documents 
       WHERE reference_code_incoming = :ref_no 
       AND id != :current_id
       AND is_deleted = 0",
      [
        'ref_no' => $newRefNo,
        'current_id' => $documentId
      ]
    )->find();

    if ($existingDoc) {
      $errors[] = 'Reference number already exists';
      http_response_code(400);
      header('Content-Type: application/json');
      echo json_encode(['success' => false, 'errors' => $errors]);
      exit;
    }
  }

  $currentFileName = $currentRecord['document_file'] ?? null;
  $newFileName = null;

  // Handle file operations
  $uploadDir = base_path("public/uploads/legislations/incoming_received_documents/");
  if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
  }

  // Check if a new file was uploaded
  if (isset($_FILES['docFileUpdate']) && $_FILES['docFileUpdate']['error'] !== UPLOAD_ERR_NO_FILE) {
    $file = $_FILES['docFileUpdate'];

    // Check if file upload was successful
    if ($file['error'] === UPLOAD_ERR_OK) {
      // Validate file type
      $allowed = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
      $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

      if (in_array($extension, $allowed)) {
        // Create safe filename based on reference number
        $cleanRefNo = preg_replace('/[^A-Z0-9_-]/', '', str_replace(' ', '_', $newRefNo));
        $newFileName = $cleanRefNo . '_' . time() . '.' . $extension;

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
        $errors[] = 'Only PDF, DOC, DOCX, JPG, PNG files are allowed.';
        $newFileName = $currentFileName; // Keep old file on invalid type
      }
    } else {
      // File upload error, keep existing file
      $newFileName = $currentFileName;
    }
  } else {
    // No new file uploaded
    if ($refNoChanged && $currentFileName) {
      // Reference number changed but no new file uploaded - rename existing file
      $cleanRefNo = preg_replace('/[^A-Z0-9_-]/', '', str_replace(' ', '_', $newRefNo));
      $extension = pathinfo($currentFileName, PATHINFO_EXTENSION);
      $newFileName = $cleanRefNo . '_' . time() . '.' . $extension;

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
      // Reference number not changed, keep existing file name
      $newFileName = $currentFileName;
    }
  }

  // Get user info
  $user = $db->query("SELECT first_name, last_name FROM users WHERE id = :id", [
    'id' => $_POST['user_id'] ?? $_SESSION['user']['user_id'] ?? $_SESSION['user']['id'] ?? 0
  ])->get();

  $user_name = !empty($user) ? strtoupper($user[0]['first_name'] . ' ' . $user[0]['last_name']) : 'Unknown';
  $user_id = $_POST['user_id'] ?? $_SESSION['user']['user_id'] ?? $_SESSION['user']['id'] ?? 0;

  // Prepare update parameters
  $updateParams = [
    'id' => $documentId,
    'date_received' => $_POST['date_received'],
    'reference_code_incoming' => $newRefNo,
    'office' => strtoupper(trim($_POST['office'] ?? '')),
    'subject' => strtoupper(trim($_POST['subject'])),
    'action_taken' => strtoupper(trim($_POST['action_taken'] ?? 'Pending')),
    'reference_code_outgoing' => strtoupper(trim($_POST['reference_code_outgoing'] ?? '')),
    'remarks' => strtoupper(trim($_POST['remarks'] ?? '')),
    'user_id' => $user_id
  ];

  // Only include document_file if we have a value
  if ($newFileName !== null) {
    $updateParams['document_file'] = $newFileName;
    $documentField = ', document_file = :document_file';
  } else {
    $documentField = '';
  }

  // Execute the update query
  $db->query(
    "UPDATE incoming_received_documents SET 
      date_received = :date_received,
      reference_code_incoming = :reference_code_incoming,
      office = :office,
      subject = :subject,
      action_taken = :action_taken,
      reference_code_outgoing = :reference_code_outgoing,
      remarks = :remarks,
      user_id = :user_id
      $documentField
      WHERE id = :id",
    $updateParams
  );

  // Insert into history table
  $db->query(
    "INSERT INTO incoming_received_documents_history (
      document_id, 
      date_processed, 
      reference_code_incoming, 
      office, 
      subject, 
      action_taken, 
      reference_code_outgoing, 
      remarks,
      modified_by
    ) VALUES (
      :document_id, 
      :date_processed, 
      :reference_code_incoming, 
      :office, 
      :subject, 
      :action_taken, 
      :reference_code_outgoing, 
      :remarks,
      :modified_by
    )",
    [
      'document_id' => $documentId,
      'date_processed' => $_POST['date_received'],
      'reference_code_incoming' => $newRefNo,
      'office' => strtoupper(trim($_POST['office'] ?? '')),
      'subject' => strtoupper(trim($_POST['subject'])),
      'action_taken' => strtoupper(trim($_POST['action_taken'] ?? 'Pending')),
      'reference_code_outgoing' => strtoupper(trim($_POST['reference_code_outgoing'] ?? '')),
      'remarks' => strtoupper(trim($_POST['remarks'] ?? '')),
      'modified_by' => $user_name
    ]
  );

  // Get the updated record
  $updatedRecord = $db->query(
    "SELECT * FROM incoming_received_documents WHERE id = :id",
    ['id' => $documentId]
  )->find();

  // Return complete response with file URL
  $responseData = [
    'success' => true,
    'message' => 'Document updated successfully!',
    'data' => [
      'id' => $updatedRecord['id'],
      'date_received' => $updatedRecord['date_received'],
      'reference_code_incoming' => $updatedRecord['reference_code_incoming'],
      'office' => $updatedRecord['office'],
      'subject' => $updatedRecord['subject'],
      'action_taken' => $updatedRecord['action_taken'],
      'reference_code_outgoing' => $updatedRecord['reference_code_outgoing'],
      'remarks' => $updatedRecord['remarks'],
      'document_file' => $updatedRecord['document_file']
    ]
  ];

  // Add full file URL for immediate use
  if ($updatedRecord['document_file']) {
    $responseData['data']['file_url'] = '/uploads/legislations/incoming_received_documents/' . $updatedRecord['document_file'];
  }

  echo json_encode($responseData);
} catch (Exception $e) {
  error_log('Error updating incoming document: ' . $e->getMessage());

  http_response_code(500);
  echo json_encode([
    'success' => false,
    'message' => 'Database error occurred. Please try again.',
    'debug' => $e->getMessage()
  ]);
}

exit();
