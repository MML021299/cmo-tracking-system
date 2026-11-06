<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

header('Content-Type: application/json');

if (empty($_POST['file_id'])) {
  http_response_code(400);
  echo json_encode(['success' => false, 'error' => 'File ID required']);
  exit;
}

$fileId = (int)$_POST['file_id'];

try {
  $file = $db->query(
    "SELECT * FROM communication_files WHERE id = :id AND is_deleted = 0",
    ['id' => $fileId]
  )->get();

  if (empty($file)) {
    http_response_code(404);
    echo json_encode(['success' => false, 'error' => 'File not found']);
    exit;
  }

  $fileRow = $file[0];
  $storedName = $fileRow['stored_name'];
  $absPath = base_path('public/uploads/communications/' . $storedName);

  // Delete physical file permanently
  if (is_file($absPath)) {
    if (!@unlink($absPath)) {
      error_log("Failed to delete physical file: {$absPath}");
    }
  }

  // Hard delete the DB record (also permanently removes it)
  $db->query("DELETE FROM communication_files WHERE id = :id", ['id' => $fileId]);

  echo json_encode(['success' => true, 'message' => 'File deleted successfully']);
} catch (Exception $e) {
  error_log("File delete error: " . $e->getMessage());
  http_response_code(500);
  echo json_encode(['success' => false, 'error' => 'Database error']);
}

exit;