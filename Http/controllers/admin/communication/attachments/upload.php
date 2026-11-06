<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

date_default_timezone_set('Asia/Manila');
header('Content-Type: application/json');

if (empty($_POST['comm_id'])) {
  http_response_code(400);
  echo json_encode(['success' => false, 'error' => 'Communication ID required']);
  exit;
}

$commId = (int)$_POST['comm_id'];

// Verify the communication item exists
$comm = $db->query("SELECT id FROM communication WHERE id = :id", ['id' => $commId])->get();
if (empty($comm)) {
  http_response_code(404);
  echo json_encode(['success' => false, 'error' => 'Communication item not found']);
  exit;
}

if (empty($_FILES['files'])) {
  http_response_code(400);
  echo json_encode(['success' => false, 'error' => 'No files uploaded']);
  exit;
}

// Upload directory: /public/uploads/communications
$uploadDir = base_path('public/uploads/communications');
if (!is_dir($uploadDir)) {
  mkdir($uploadDir, 0775, true);
}

if (!is_writable($uploadDir)) {
  http_response_code(500);
  echo json_encode(['success' => false, 'error' => 'Upload directory is not writable']);
  exit;
}

$maxSize = 20 * 1024 * 1024; // 20MB per file

$userName = 'Unknown';
$userId = $_SESSION['user']['user_id'] ?? $_SESSION['user']['id'] ?? 0;
$userRow = $db->query("SELECT first_name, last_name FROM users WHERE id = :id", ['id' => $userId])->get();
if (!empty($userRow)) {
  $userName = strtoupper($userRow[0]['first_name'] . ' ' . $userRow[0]['last_name']);
}

$uploaded = [];
$errors = [];

// Normalize $_FILES['files'] into a list
$fileList = [];
$names = $_FILES['files']['name'];
if (is_array($names)) {
  $count = count($names);
  for ($i = 0; $i < $count; $i++) {
    $fileList[] = [
      'name'     => $_FILES['files']['name'][$i],
      'type'     => $_FILES['files']['type'][$i],
      'tmp_name' => $_FILES['files']['tmp_name'][$i],
      'error'    => $_FILES['files']['error'][$i],
      'size'     => $_FILES['files']['size'][$i],
    ];
  }
} else {
  $fileList[] = [
    'name'     => $_FILES['files']['name'],
    'type'     => $_FILES['files']['type'],
    'tmp_name' => $_FILES['files']['tmp_name'],
    'error'    => $_FILES['files']['error'],
    'size'     => $_FILES['files']['size'],
  ];
}

foreach ($fileList as $file) {
  if ($file['error'] !== UPLOAD_ERR_OK) {
    $errors[] = "{$file['name']}: upload error ({$file['error']})";
    continue;
  }
  if ($file['size'] > $maxSize) {
    $errors[] = "{$file['name']}: exceeds 20MB limit";
    continue;
  }
  if ($file['size'] <= 0) {
    $errors[] = "{$file['name']}: empty file";
    continue;
  }

  $originalName = $file['name'];
  $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
  $baseName = pathinfo($originalName, PATHINFO_FILENAME);
  // Sanitize base name for stored name
  $safeBase = preg_replace('/[^A-Za-z0-9_\-]/', '_', $baseName);
  if ($safeBase === '') $safeBase = 'file';

  // Build unique stored name: comm{id}_{timestamp}_{random}_{safeBase}.{ext}
  $storedName = 'comm' . $commId . '_' . time() . '_' . bin2hex(random_bytes(4)) . '_' . $safeBase . ($ext ? '.' . $ext : '');
  // Limit length
  if (strlen($storedName) > 200) {
    $storedName = 'comm' . $commId . '_' . time() . '_' . bin2hex(random_bytes(4)) . ($ext ? '.' . $ext : '');
  }

  $targetPath = $uploadDir . DIRECTORY_SEPARATOR . $storedName;

  if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
    $errors[] = "{$originalName}: failed to save file";
    continue;
  }

  // Determine MIME
  $mime = $file['type'];
  if (function_exists('mime_content_type') && is_file($targetPath)) {
    $detected = @mime_content_type($targetPath);
    if ($detected) $mime = $detected;
  }

  // Relative path used by web to serve the file: /uploads/communications/<storedName>
  $relativePath = '/uploads/communications/' . $storedName;

  try {
    $db->query(
      "INSERT INTO communication_files
             (communication_id, original_name, stored_name, file_path, file_size, file_type, file_extension, uploaded_by, uploaded_by_id)
             VALUES (:communication_id, :original_name, :stored_name, :file_path, :file_size, :file_type, :file_extension, :uploaded_by, :uploaded_by_id)",
      [
        'communication_id' => $commId,
        'original_name' => $originalName,
        'stored_name' => $storedName,
        'file_path' => $relativePath,
        'file_size' => $file['size'],
        'file_type' => $mime,
        'file_extension' => $ext,
        'uploaded_by' => $userName,
        'uploaded_by_id' => $userId,
      ]
    );

    $uploaded[] = [
      'id' => $db->lastInsertId(),
      'original_name' => $originalName,
      'stored_name' => $storedName,
      'file_path' => $relativePath,
      'size' => $file['size'],
    ];
  } catch (Exception $e) {
    // DB failed — remove file
    @unlink($targetPath);
    $errors[] = "{$originalName}: database error";
    error_log("File upload DB error: " . $e->getMessage());
  }
}

if (empty($uploaded) && !empty($errors)) {
  http_response_code(400);
  echo json_encode(['success' => false, 'error' => implode('; ', $errors)]);
  exit;
}

echo json_encode([
  'success' => true,
  'uploaded' => $uploaded,
  'errors' => $errors,
]);

exit;