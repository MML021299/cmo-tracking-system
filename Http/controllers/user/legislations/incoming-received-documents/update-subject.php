<?php
// incoming-received-document-update-subject.php
use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

date_default_timezone_set('Asia/Manila');
$currentDateTime = date('Y-m-d H:i:s');

$errors = [];

// Validate required fields
if (empty($_POST['id']) || empty($_POST['subject'])) {
  $errors[] = "ID and Subject are required";
}

if (!empty($errors)) {
  http_response_code(400);
  header('Content-Type: application/json');
  echo json_encode(['success' => false, 'errors' => $errors]);
  exit;
}

try {
  $documentId = $_POST['id'];
  $newSubject = strtoupper(trim($_POST['subject']));

  // Get the current record
  $currentRecord = $db->query(
    "SELECT * FROM incoming_received_documents WHERE id = :id",
    ['id' => $documentId]
  )->findOrFail();

  // Get user info
  $user = $db->query("SELECT first_name, last_name FROM users WHERE id = :id", [
    'id' => $_POST['user_id'] ?? $_SESSION['user']['user_id'] ?? $_SESSION['user']['id'] ?? 0
  ])->get();

  $user_name = !empty($user) ? strtoupper($user[0]['first_name'] . ' ' . $user[0]['last_name']) : 'Unknown';
  $user_id = $_POST['user_id'] ?? $_SESSION['user']['user_id'] ?? $_SESSION['user']['id'] ?? 0;

  // Update only the subject in the main table
  $db->query(
    "UPDATE incoming_received_documents SET 
            subject = :subject,
            user_id = :user_id
            WHERE id = :id",
    [
      'id' => $documentId,
      'subject' => $newSubject,
      'user_id' => $user_id
    ]
  );

  // Insert into history table with only subject change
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
      'date_processed' => $currentRecord['date_received'],
      'reference_code_incoming' => $currentRecord['reference_code_incoming'],
      'office' => $currentRecord['office'],
      'subject' => $newSubject,
      'action_taken' => $currentRecord['action_taken'],
      'reference_code_outgoing' => $currentRecord['reference_code_outgoing'],
      'remarks' => $currentRecord['remarks'],
      'modified_by' => $user_name . ' (Subject updated)'
    ]
  );

  // Get the updated record
  $updatedRecord = $db->query(
    "SELECT * FROM incoming_received_documents WHERE id = :id",
    ['id' => $documentId]
  )->find();

  // Return response
  $responseData = [
    'success' => true,
    'message' => 'Subject updated successfully!',
    'data' => [
      'id' => $updatedRecord['id'],
      'subject' => $updatedRecord['subject']
    ]
  ];

  echo json_encode($responseData);
} catch (Exception $e) {
  error_log('Error updating subject: ' . $e->getMessage());

  http_response_code(500);
  echo json_encode([
    'success' => false,
    'message' => 'Database error occurred. Please try again.',
    'debug' => $e->getMessage()
  ]);
}

exit();