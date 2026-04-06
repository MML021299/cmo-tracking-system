<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

$errors = [];

date_default_timezone_set('Asia/Manila');

$currentDateTime = date('Y-m-d h:i A');

$column = $_POST['column'] ?? '';
$value = $_POST['value'] ?? '';
$id = $_POST['id'] ?? '';

// Validate required parameters
if (empty($column) || empty($id)) {
  http_response_code(400);
  echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
  exit;
}

$allowed = ['date_processed', 'comment', 'action_taken', 'reference_code', 'received_by', 'office', 'particular', 'document_type'];

if (!in_array($column, $allowed)) {
  http_response_code(400);
  echo json_encode(['success' => false, 'message' => 'Invalid column name']);
  exit;
}

try {
  if ($column === 'action_taken') {
    $communication = $db->query("SELECT office FROM history WHERE id = :id", [
      'id' => $id
    ])->findOrFail();

    $db->query("UPDATE history SET action_taken = :action_taken WHERE id = :id", [
      'action_taken' => strtoupper($value),
      'id' => $id
    ]);
  } else {
    $sql = "UPDATE history SET $column = :value WHERE id = :id";

    $db->query($sql, [
      'value' => strtoupper($value),
      'id' => $id
    ]);
  }

  // Return success response
  echo json_encode([
    'success' => true,
    'message' => 'Updated successfully',
    'id' => $id,
    'column' => $column,
    'value' => strtoupper($value)
  ]);
} catch (Exception $e) {
  http_response_code(500);
  echo json_encode([
    'success' => false,
    'message' => 'Database error: ' . $e->getMessage()
  ]);
}