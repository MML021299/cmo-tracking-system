<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

if (empty($_GET['file_id'])) {
  http_response_code(400);
  exit('File ID required');
}

$fileId = (int)$_GET['file_id'];
$mode = $_GET['mode'] ?? 'inline';

try {
  $file = $db->query(
    "SELECT * FROM communication_files WHERE id = :id AND is_deleted = 0",
    ['id' => $fileId]
  )->get();

  if (empty($file)) {
    http_response_code(404);
    exit('File not found');
  }

  $row = $file[0];
  $absPath = base_path('public/uploads/communications/' . $row['stored_name']);

  if (!is_file($absPath)) {
    http_response_code(404);
    exit('Physical file missing');
  }

  $filename = $row['original_name'];
  $mime = $row['file_type'] ?: 'application/octet-stream';
  $filesize = filesize($absPath);

  // Clear any output buffering to avoid corrupting binary data
  while (ob_get_level()) {
    ob_end_clean();
  }

  header('Content-Type: ' . $mime);
  header('Content-Length: ' . $filesize);
  if ($mode === 'download') {
    $safeFilename = str_replace(['"', "\r", "\n"], '', $filename);
    header('Content-Disposition: attachment; filename="' . $safeFilename . '"');
  } else {
    header('Content-Disposition: inline; filename="' . str_replace(['"', "\r", "\n"], '', $filename) . '"');
  }
  header('X-Content-Type-Options: nosniff');
  header('Cache-Control: private, max-age=0, must-revalidate');

  readfile($absPath);

  exit;
} catch (Exception $e) {
  error_log("File serve error: " . $e->getMessage());
  http_response_code(500);
  exit('Error serving file');

}