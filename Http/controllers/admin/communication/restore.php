<?php
// communication-restore.php
use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

// Check if request is AJAX
if (empty($_POST['item_id'])) {
  http_response_code(400);
  header('Content-Type: application/json');
  echo json_encode(['success' => false, 'error' => 'Item ID is required']);
  exit;
}

$currentUserId = $_SESSION['user']['user_id'] ?? $_SESSION['user']['id'] ?? 0;
$itemId = $_POST['item_id'];

try {
  $communication = $db->query("SELECT * FROM communication WHERE id = :id AND is_deleted = 1", [
    'id' => $itemId
  ])->findOrFail();

  // Check if item exists and is deleted
  if (!$communication) {
    http_response_code(404);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Item not found or not deleted']);
    exit;
  }

  // Restore - set is_deleted to 0 (false)
  $db->query("UPDATE communication SET is_deleted = 0 WHERE id = :id", [
    'id' => $itemId
  ]);

  // Return success response as JSON
  header('Content-Type: application/json');
  echo json_encode([
    'success' => true,
    'message' => 'Item restored successfully!',
    'restored_id' => $itemId
  ]);
} catch (Exception $e) {
  // Log the error
  error_log("Restore error: " . $e->getMessage());

  // Return error response
  http_response_code(500);
  header('Content-Type: application/json');
  echo json_encode([
    'success' => false,
    'error' => 'Database error occurred. Please try again.'
  ]);
}

exit;