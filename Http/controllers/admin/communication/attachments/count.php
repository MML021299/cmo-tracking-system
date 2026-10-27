<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);
header('Content-Type: application/json');

if (empty($_GET['comm_ids'])) {
  echo json_encode(['success' => true, 'counts' => []]);
  exit;
}

$ids = array_filter(array_map('intval', explode(',', $_GET['comm_ids'])));
if (empty($ids)) {
  echo json_encode(['success' => true, 'counts' => []]);
  exit;
}

$placeholders = implode(',', array_fill(0, count($ids), '?'));
try {
  $rows = $db->query(
    "SELECT communication_id, COUNT(*) AS cnt
         FROM communication_files
         WHERE is_deleted = 0 AND communication_id IN ($placeholders)
         GROUP BY communication_id",
    array_values($ids)
  )->get();

  $counts = [];
  foreach ($rows as $r) {
    $counts[(int)$r['communication_id']] = (int)$r['cnt'];
  }
  echo json_encode(['success' => true, 'counts' => $counts]);
} catch (Exception $e) {
  error_log("File count error: " . $e->getMessage());
  http_response_code(500);
  echo json_encode(['success' => false, 'error' => 'Database error']);
}

exit;