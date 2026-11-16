<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

// Whitelist of allowed areas and their DB tables/columns
// "area" => [relative upload path, table name, file column, is_deleted column (nullable)]
$areas = [
  'executive_orders'      => ['uploads/executive_orders/',            'executive_orders',            'document_file', 'is_deleted'],
  'office_orders'         => ['uploads/office_orders/',               'office_orders',               'document_file', 'is_deleted'],
  'outgoing_documents'    => ['uploads/outgoing_documents/',          'outgoing_documents',          'document_file', 'is_deleted'],
  'resolutions'           => ['uploads/legislations/resolutions/',    'resolutions',                 'document_file', 'is_deleted'],
  'general'               => ['uploads/legislations/ordinances/general/',       'general',        'document_file', 'is_deleted'],
  'appropriation'         => ['uploads/legislations/ordinances/appropriation/', 'appropriation',  'document_file', 'is_deleted'],
  'tax'                   => ['uploads/legislations/ordinances/tax/',           'tax',            'document_file', 'is_deleted'],
  'agreements'            => ['uploads/legislations/agreements/',     'agreements',                  'document_file', 'is_deleted'],
  'endorsement_to_sp'     => ['uploads/legislations/endorsements/',   'endorsement_to_sp',           'document_file', 'is_deleted'],
  'incoming_received_documents' => ['uploads/legislations/incoming_received_documents/', 'incoming_received_documents', 'document_file', 'is_deleted'],
];

$area = $_GET['area'] ?? '';
$file = $_GET['file'] ?? '';

// Validate area
if (!isset($areas[$area])) {
  http_response_code(400);
  exit('Invalid area');
}

// Sanitize file name — no path traversal
$file = basename(trim($file));
if ($file === '' || $file === '.' || $file === '..') {
  http_response_code(400);
  exit('Invalid file');
}

[$relPath, $table, $fileColumn, $deletedColumn] = $areas[$area];

$absPath = base_path('public/' . $relPath . $file);

// File must exist physically
if (!is_file($absPath)) {
  http_response_code(404);
  exit('File not found');
}

// Authorization: verify a DB record references this file.
// This prevents users from probing arbitrary filenames even within the same folder.
try {
  $sql = "SELECT id FROM {$table} WHERE {$fileColumn} = :file";
  if ($deletedColumn) {
    // We still allow viewing deleted items (admin can toggle) — but if you want
    // to block deleted files entirely, add: "AND {$deletedColumn} = 0"
    // For now we allow any existing DB reference.
  }
  $sql .= " LIMIT 1";

  $record = $db->query($sql, ['file' => $file])->find();

  if (!$record) {
    http_response_code(404);
    exit('File not found');
  }
} catch (Exception $e) {
  error_log("File serve DB error: " . $e->getMessage());
  http_response_code(500);
  exit('Server error');
}

// Detect MIME
$mime = 'application/octet-stream';
if (function_exists('mime_content_type')) {
  $detected = @mime_content_type($absPath);
  if ($detected) $mime = $detected;
}

$mode = $_GET['mode'] ?? 'inline';
$filesize = filesize($absPath);

// Clear any output buffering to avoid corrupting binary data
while (ob_get_level()) {
  ob_end_clean();
}

header('Content-Type: ' . $mime);
header('Content-Length: ' . $filesize);

$safeFilename = str_replace(['"', "\r", "\n"], '', $file);
if ($mode === 'download') {
  header('Content-Disposition: attachment; filename="' . $safeFilename . '"');
} else {
  header('Content-Disposition: inline; filename="' . $safeFilename . '"');
}

header('X-Content-Type-Options: nosniff');
header('Cache-Control: private, max-age=0, must-revalidate');

readfile($absPath);
exit;