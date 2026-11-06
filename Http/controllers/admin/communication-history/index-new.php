<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

// Get communication ID from query parameter
$id = $_GET['id'] ?? 0;

// Fetch the communication item
$communication = $db->query('SELECT * FROM communication WHERE id = :id AND is_deleted = 0', [
  'id' => $id
])->find();

// If item doesn't exist or is deleted, show error
if (!$communication) {
  echo '<div class="alert alert-danger">Communication item not found or has been deleted.</div>';
  exit;
}

// Fetch history records for this communication item
$history = $db->query('SELECT * FROM history WHERE communication_id = :communication_id ORDER BY id DESC', [
  'communication_id' => $id
])->get();

// Parse date_created to extract date only
$dateTime = explode(' ', $communication['date_created']);
$dateOnly = $dateTime[0] ?? 'N/A';
