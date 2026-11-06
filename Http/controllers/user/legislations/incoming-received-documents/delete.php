<?php
// incoming-received-documents/delete.php
use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

// Check if request is AJAX
if (empty($_POST['document_id'])) {
  http_response_code(400);
  header('Content-Type: application/json');
  echo json_encode(['success' => false, 'error' => 'Document ID is required']);
  exit;
}

$currentUserId = $_SESSION['user']['user_id'] ?? $_SESSION['user']['id'] ?? 0;
$documentId = $_POST['document_id'];

try {
  $document = $db->query("SELECT * FROM incoming_received_documents WHERE id = :id AND is_deleted = 0", [
    'id' => $documentId
  ])->findOrFail();

  // Check if document exists and is not already deleted
  if (!$document) {
    http_response_code(404);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Document not found or already deleted']);
    exit;
  }

  // // Uncomment if you need authorization logic
  // if (!($_SESSION['user']['is_admin'] ?? false)) {
  //     if ($document['user_id'] !== $currentUserId) {
  //         http_response_code(403);
  //         header('Content-Type: application/json');
  //         echo json_encode(['success' => false, 'error' => 'You are not authorized to delete this document']);
  //         exit;
  //     }
  // }

  // Soft delete - set is_deleted to 1 (true)
  $db->query("UPDATE incoming_received_documents SET is_deleted = 1 WHERE id = :id", [
    'id' => $documentId
  ]);

  // Return success response
  header('Content-Type: application/json');
  echo json_encode([
    'success' => true,
    'message' => 'Document deleted successfully!',
    'deleted_id' => $documentId
  ]);
} catch (Exception $e) {
  // Log the error
  error_log("Delete error: " . $e->getMessage());

  // Return error response
  http_response_code(500);
  header('Content-Type: application/json');
  echo json_encode([
    'success' => false,
    'error' => 'Database error occurred. Please try again.'
  ]);
}

exit;