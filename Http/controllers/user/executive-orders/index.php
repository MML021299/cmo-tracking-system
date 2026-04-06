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
    $_SESSION['show_deleted_eo'] = true;
  } elseif (isset($_GET['show_deleted']) && $_GET['show_deleted'] == 0) {
    $showDeleted = false;
    unset($_SESSION['show_deleted_eo']);
  } elseif (isset($_SESSION['show_deleted_eo']) && $_SESSION['show_deleted_eo']) {
    $showDeleted = true;
  }
}

// Fetch executive orders based on deletion status
if ($showDeleted) {
  // Show all items (including deleted) for admin
  $executiveOrders = $db->query('SELECT id, order_number, particular, date_signed, action_taken, document_file, comment, is_deleted FROM executive_orders ORDER BY date_signed DESC, order_number DESC')->get();
} else {
  // Show only non-deleted items
  $executiveOrders = $db->query('SELECT id, order_number, particular, date_signed, action_taken, document_file, comment, is_deleted FROM executive_orders WHERE is_deleted = 0 ORDER BY date_signed DESC, order_number DESC')->get();
}

view("/user/executive-orders/index.view.php", [
  'heading' => 'Executive Orders',
  'executiveOrders' => $executiveOrders,
  'showDeleted' => $showDeleted,
  'isAdmin' => isset($_SESSION['user']['is_admin']) ? $_SESSION['user']['is_admin'] : 0,
]);