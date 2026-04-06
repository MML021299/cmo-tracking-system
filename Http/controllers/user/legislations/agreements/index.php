<?php
// /controllers/legislations/agreements/index.php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

// Check if user wants to see deleted items (admin only)
$showDeleted = false;
$isAdmin = isset($_SESSION['user']['is_admin']) && $_SESSION['user']['is_admin'] == 1;

if ($isAdmin) {
  // Check for show_deleted parameter in GET or SESSION
  if (isset($_GET['show_deleted']) && $_GET['show_deleted'] == 1) {
    $showDeleted = true;
    $_SESSION['show_deleted_agreements'] = true;
  } elseif (isset($_GET['show_deleted']) && $_GET['show_deleted'] == 0) {
    $showDeleted = false;
    unset($_SESSION['show_deleted_agreements']);
  } elseif (isset($_SESSION['show_deleted_agreements']) && $_SESSION['show_deleted_agreements']) {
    $showDeleted = true;
  }
}

// Fetch agreements based on deletion status
if ($showDeleted) {
  // Show all items (including deleted) for admin
  $agreements = $db->query('SELECT * FROM agreements')->get();
} else {
  // Show only non-deleted items
  $agreements = $db->query('SELECT * FROM agreements WHERE is_deleted = 0')->get();
}

// Process agreements to extract only date part for display
$processedAgreements = array_map(function ($agreement) {
  // Function to extract just the date part (YYYY-MM-DD) from datetime strings
  $extractDate = function ($dateTime) {
    if (!$dateTime || $dateTime === '') {
      return '';
    }
    if (strpos($dateTime, ' ') !== false) {
      $parts = explode(' ', $dateTime);
      return $parts[0]; // Get YYYY-MM-DD part
    }
    return $dateTime;
  };

  return [
    'id' => $agreement['id'],
    'agreements' => $agreement['agreements'],
    'category' => $agreement['category'],
    'date_signed' => $extractDate($agreement['date_signed']),
    'comments' => $agreement['comments'],
    'document_file' => $agreement['document_file'],
    'is_deleted' => $agreement['is_deleted'] ?? 0,
  ];
}, $agreements);

view("/user/legislations/agreements/index.view.php", [
  'heading' => 'Agreements',
  'agreements' => $processedAgreements,
  'showDeleted' => $showDeleted,
  'isAdmin' => $isAdmin ? 1 : 0,
]);