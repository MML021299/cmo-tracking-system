<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

// Check if user wants to see deleted items (admin only)
$showDeleted = false;
if (isset($_SESSION['user']['is_admin']) && $_SESSION['user']['is_admin'] == 1) {
  // Check for show_deleted parameter in GET or SESSION
  if (isset($_GET['show_deleted']) && $_GET['show_deleted'] == 1) {
    $showDeleted = true;
    $_SESSION['show_deleted_od'] = true;
  } elseif (isset($_GET['show_deleted']) && $_GET['show_deleted'] == 0) {
    $showDeleted = false;
    unset($_SESSION['show_deleted_od']);
  } elseif (isset($_SESSION['show_deleted_od']) && $_SESSION['show_deleted_od']) {
    $showDeleted = true;
  }
}

// Fetch outgoing documents based on deletion status
if ($showDeleted) {
  // Show all items (including deleted) for admin
  $outgoingDocuments = $db->query('SELECT id, date, addressee, office, iso_number, particular, cmo_personnel, action_updates, document_file, comment, is_deleted FROM outgoing_documents ORDER BY date DESC')->get();
} else {
  // Show only non-deleted items
  $outgoingDocuments = $db->query('SELECT id, date, addressee, office, iso_number, particular, cmo_personnel, action_updates, document_file, comment, is_deleted FROM outgoing_documents WHERE is_deleted = 0 ORDER BY date DESC')->get();
}

view("/user/outgoing-documents/index.view.php", [
  'heading' => 'Outgoing Documents',
  'outgoingDocuments' => $outgoingDocuments,
  'showDeleted' => $showDeleted,
  'isAdmin' => isset($_SESSION['user']['is_admin']) ? $_SESSION['user']['is_admin'] : 0,
]);