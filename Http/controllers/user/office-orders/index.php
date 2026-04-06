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
    $_SESSION['show_deleted_oo'] = true;
  } elseif (isset($_GET['show_deleted']) && $_GET['show_deleted'] == 0) {
    $showDeleted = false;
    unset($_SESSION['show_deleted_oo']);
  } elseif (isset($_SESSION['show_deleted_oo']) && $_SESSION['show_deleted_oo']) {
    $showDeleted = true;
  }
}

// Fetch office orders based on deletion status
if ($showDeleted) {
  // Show all items (including deleted) for admin
  $officeOrders = $db->query('SELECT id, order_number, office, particular, date_signed, document_file, comment, is_deleted FROM office_orders ORDER BY date_signed DESC, order_number DESC')->get();
} else {
  // Show only non-deleted items
  $officeOrders = $db->query('SELECT id, order_number, office, particular, date_signed, document_file, comment, is_deleted FROM office_orders WHERE is_deleted = 0 ORDER BY date_signed DESC, order_number DESC')->get();
}

view("/user/office-orders/index.view.php", [
  'heading' => 'Office Orders',
  'officeOrders' => $officeOrders,
  'showDeleted' => $showDeleted,
  'isAdmin' => isset($_SESSION['user']['is_admin']) ? $_SESSION['user']['is_admin'] : 0,
]);