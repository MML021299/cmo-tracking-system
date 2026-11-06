<?php
// incoming-received-document-create.php
use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

date_default_timezone_set('Asia/Manila');
$currentDateTime = date('Y-m-d H:i:s');

// Debug: Log received data
error_log("Create form data received: " . print_r($_POST, true));

// Validate required fields (document file is NOT required)
$requiredFields = ['date_received', 'reference_code_incoming', 'office', 'subject'];
$errors = [];

foreach ($requiredFields as $field) {
  if (empty($_POST[$field]) || trim($_POST[$field]) === '') {
    $errors[] = "Field '$field' is required";
  }
}

// Note: File upload is now optional, so no validation for $_FILES

if (!empty($errors)) {
  http_response_code(400);
  header('Content-Type: application/json');
  echo json_encode(['success' => false, 'errors' => $errors]);
  exit;
}

try {
  // Check if reference number already exists
  $existingDoc = $db->query(
    "SELECT id FROM incoming_received_documents WHERE reference_code_incoming = :ref_no AND is_deleted = 0",
    ['ref_no' => strtoupper(trim($_POST['reference_code_incoming']))]
  )->find();

  if ($existingDoc) {
    $errors[] = 'Reference number already exists';
    http_response_code(400);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
  }

  // Handle file upload (OPTIONAL)
  $uploadedFileName = '';
  if (isset($_FILES['docFileCreate']) && $_FILES['docFileCreate']['error'] !== UPLOAD_ERR_NO_FILE) {
    $file = $_FILES['docFileCreate'];
    $allowed = ['pdf', 'doc', 'docx', 'jpg', 'jpeg', 'png'];
    $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

    if ($file['error'] === UPLOAD_ERR_OK) {
      if (in_array($extension, $allowed)) {
        // Clean the reference number for filename
        $cleanRefNo = preg_replace('/[^A-Z0-9_-]/', '', str_replace(' ', '_', strtoupper(trim($_POST['reference_code_incoming']))));
        $newFileName = $cleanRefNo . '_' . time() . '.' . $extension;

        $uploadPath = base_path("public/uploads/legislations/incoming_received_documents/" . $newFileName);

        // Ensure upload directory exists
        $uploadDir = base_path("public/uploads/legislations/incoming_received_documents/");
        if (!is_dir($uploadDir)) {
          mkdir($uploadDir, 0755, true);
        }

        if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
          $uploadedFileName = $newFileName;
        } else {
          $errors[] = 'Failed to save uploaded file.';
        }
      } else {
        $errors[] = 'Only PDF, DOC, DOCX, JPG, PNG files are allowed.';
      }
    } else {
      $errors[] = 'File upload error: ' . $file['error'];
    }
  }

  if (!empty($errors)) {
    http_response_code(400);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'errors' => $errors]);
    exit;
  }

  // Get user info
  $user = $db->query("SELECT first_name, last_name FROM users WHERE id = :id", [
    'id' => $_SESSION['user']['user_id'] ?? $_SESSION['user']['id'] ?? 0
  ])->get();

  $user_name = !empty($user) ? strtoupper($user[0]['first_name'] . ' ' . $user[0]['last_name']) : 'Unknown';
  $user_id = $_SESSION['user']['user_id'] ?? $_SESSION['user']['id'] ?? 0;

  // Insert into incoming_received_documents table
  $db->query(
    "INSERT INTO incoming_received_documents (
      date_received, 
      reference_code_incoming, 
      office, 
      subject, 
      action_taken, 
      reference_code_outgoing, 
      remarks, 
      document_file, 
      user_id
    ) VALUES (
      :date_received, 
      :reference_code_incoming, 
      :office, 
      :subject, 
      :action_taken, 
      :reference_code_outgoing, 
      :remarks, 
      :document_file, 
      :user_id
    )",
    [
      'date_received' => $_POST['date_received'],
      'reference_code_incoming' => strtoupper(trim($_POST['reference_code_incoming'])),
      'office' => strtoupper(trim($_POST['office'])),
      'subject' => strtoupper(trim($_POST['subject'])),
      'action_taken' => strtoupper(trim($_POST['action_taken'] ?? 'Pending')),
      'reference_code_outgoing' => strtoupper(trim($_POST['reference_code_outgoing'] ?? '')),
      'remarks' => strtoupper(trim($_POST['remarks'] ?? '')),
      'document_file' => $uploadedFileName, // Can be null
      'user_id' => $user_id
    ]
  );

  $newId = $db->lastInsertId();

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
      'document_id' => $newId,
      'date_processed' => $_POST['date_received'],
      'reference_code_incoming' => strtoupper(trim($_POST['reference_code_incoming'])),
      'office' => strtoupper(trim($_POST['office'])),
      'subject' => strtoupper(trim($_POST['subject'])),
      'action_taken' => strtoupper(trim($_POST['action_taken'] ?? 'Pending')),
      'reference_code_outgoing' => strtoupper(trim($_POST['reference_code_outgoing'] ?? '')),
      'remarks' => strtoupper(trim($_POST['remarks'] ?? '')),
      'modified_by' => $user_name
    ]
  );

  // Get the created record
  $newRecord = $db->query(
    "SELECT * FROM incoming_received_documents WHERE id = :id",
    ['id' => $newId]
  )->find();

  // Prepare response data
  $responseData = [
    'success' => true,
    'message' => 'Document created successfully!',
    'id' => $newId,
    'data' => [
      'id' => $newRecord['id'],
      'date_received' => $newRecord['date_received'],
      'reference_code_incoming' => $newRecord['reference_code_incoming'],
      'office' => $newRecord['office'],
      'subject' => $newRecord['subject'],
      'action_taken' => $newRecord['action_taken'],
      'reference_code_outgoing' => $newRecord['reference_code_outgoing'],
      'remarks' => $newRecord['remarks'],
      'document_file' => $newRecord['document_file']
    ]
  ];

  // Add file URL if file exists
  if ($newRecord['document_file']) {
    $responseData['data']['file_url'] = '/uploads/legislations/incoming_received_documents/' . $newRecord['document_file'];
  }

  // Return success response
  header('Content-Type: application/json');
  echo json_encode($responseData);
} catch (Exception $e) {
  // Log the error
  error_log("Create error: " . $e->getMessage());

  // Return error response
  http_response_code(500);
  header('Content-Type: application/json');
  echo json_encode([
    'success' => false,
    'message' => 'Database error occurred. Please try again.',
    'debug' => $e->getMessage()
  ]);
}

exit;