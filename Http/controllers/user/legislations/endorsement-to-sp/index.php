<?php
// /controllers/legislations/endorsement-to-sp/index.php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

// Check if user wants to see deleted items (admin only)
$showDeleted = false;
if (isset($_SESSION['user']['is_admin']) && $_SESSION['user']['is_admin'] == 1) {
  // Check for show_deleted parameter in GET or SESSION
  if (isset($_GET['show_deleted']) && $_GET['show_deleted'] == 1) {
    $showDeleted = true;
    $_SESSION['show_deleted_es'] = true;
  } elseif (isset($_GET['show_deleted']) && $_GET['show_deleted'] == 0) {
    $showDeleted = false;
    unset($_SESSION['show_deleted_es']);
  } elseif (isset($_SESSION['show_deleted_es']) && $_SESSION['show_deleted_es']) {
    $showDeleted = true;
  }
}

// Fetch endorsements based on deletion status
if ($showDeleted) {
  // Show all items (including deleted) for admin
  $endorsements = $db->query('SELECT * FROM endorsement_to_sp')->get();
} else {
  // Show only non-deleted items
  $endorsements = $db->query('SELECT * FROM endorsement_to_sp WHERE is_deleted = 0')->get();
}

// Process endorsements to extract date parts for display
$processedEndorsements = array_map(function ($endorsement) {
  // Extract date parts from the stored datetime strings
  $dateTime = $endorsement['date'] ?? '';
  $dateOnly = $dateTime;

  if (strpos($dateTime, ' ') !== false) {
    $parts = explode(' ', $dateTime);
    $dateOnly = $parts[0]; // Get YYYY-MM-DD part
  }

  $dateReceivedTime = $endorsement['date_received'] ?? '';
  $dateReceivedOnly = $dateReceivedTime;

  if (strpos($dateReceivedTime, ' ') !== false) {
    $parts = explode(' ', $dateReceivedTime);
    $dateReceivedOnly = $parts[0]; // Get YYYY-MM-DD part
  }

  return [
    'id' => $endorsement['id'],
    'date' => $dateOnly, // Only show date part for Date column
    'particular' => $endorsement['particular'],
    'date_received' => $dateReceivedOnly, // Only show date part for Date Received column
    'remarks' => $endorsement['remarks'],
    'document_file' => $endorsement['document_file'],
    'is_deleted' => $endorsement['is_deleted'] ?? 0,
  ];
}, $endorsements);

view("/user/legislations/endorsement-to-sp/index.view.php", [
  'heading' => 'Endorsement to SP',
  'endorsements' => $processedEndorsements,
  'showDeleted' => $showDeleted,
  'isAdmin' => isset($_SESSION['user']['is_admin']) ? $_SESSION['user']['is_admin'] : 0,
]);