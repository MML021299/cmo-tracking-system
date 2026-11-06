<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

header('Content-Type: application/json');

if (empty($_GET['comm_id'])) {
  http_response_code(400);
  echo json_encode(['success' => false, 'error' => 'Communication ID required']);
  exit;
}

$commId = (int)$_GET['comm_id'];

try {
  $files = $db->query(
    "SELECT id, original_name, stored_name, file_path, file_size, file_type, file_extension, uploaded_by, uploaded_at
         FROM communication_files
         WHERE communication_id = :comm_id AND is_deleted = 0
         ORDER BY uploaded_at DESC",
    ['comm_id' => $commId]
  )->get();

  // Format file sizes
  foreach ($files as &$file) {
    $file['formatted_size'] = formatFileSize((int)$file['file_size']);
    $file['is_image'] = in_array(strtolower($file['file_extension']), ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg']);
    $file['is_pdf'] = strtolower($file['file_extension']) === 'pdf';
  }
  unset($file);

  echo json_encode(['success' => true, 'files' => $files]);
} catch (Exception $e) {
  error_log("Files list error: " . $e->getMessage());
  http_response_code(500);
  echo json_encode(['success' => false, 'error' => 'Database error']);
}
exit;

function formatFileSize($bytes)
{
  if ($bytes >= 1073741824) return number_format($bytes / 1073741824, 2) . ' GB';
  if ($bytes >= 1048576)    return number_format($bytes / 1048576, 2) . ' MB';
  if ($bytes >= 1024)       return number_format($bytes / 1024, 2) . ' KB';
  return $bytes . ' B';
}