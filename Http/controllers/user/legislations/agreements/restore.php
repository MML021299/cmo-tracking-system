<?php
// /controllers/legislations/agreements/restore.php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

// Check if item_id is provided
if (!isset($_POST['item_id']) || empty($_POST['item_id'])) {
  http_response_code(400);
  echo json_encode(['success' => false, 'message' => 'Item ID is required.']);
  exit();
}

$itemId = $_POST['item_id'];

try {
  // Restore - set is_deleted back to 0
  $db->query("UPDATE agreements SET is_deleted = 0 WHERE id = :id", [
    'id' => $itemId
  ]);

  // Return JSON response for AJAX
  echo json_encode([
    'success' => true,
    'message' => 'Agreement restored successfully!'
  ]);
} catch (Exception $e) {
  error_log('Error restoring agreement: ' . $e->getMessage());

  http_response_code(500);
  echo json_encode([
    'success' => false,
    'message' => 'Error restoring agreement. Please try again.'
  ]);
}

exit();