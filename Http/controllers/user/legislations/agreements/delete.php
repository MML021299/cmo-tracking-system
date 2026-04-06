<?php
// /controllers/legislations/agreements/delete.php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

// Check if item_id is provided
if (!isset($_POST['id']) || empty($_POST['id'])) {
  http_response_code(400);
  echo json_encode(['success' => false, 'message' => 'Item ID is required.']);
  exit();
}

$itemId = $_POST['id'];

try {
  // Soft delete - flag as deleted instead of hard delete
  $db->query("UPDATE agreements SET is_deleted = 1 WHERE id = :id", [
    'id' => $itemId
  ]);

  // Return JSON response for AJAX
  echo json_encode([
    'success' => true,
    'message' => 'Agreement deleted successfully!'
  ]);
} catch (Exception $e) {
  error_log('Error deleting agreement: ' . $e->getMessage());

  http_response_code(500);
  echo json_encode([
    'success' => false,
    'message' => 'Error deleting agreement. Please try again.'
  ]);
}

exit();