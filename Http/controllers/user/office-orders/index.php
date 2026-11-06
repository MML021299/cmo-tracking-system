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

$isAdmin = isset($_SESSION['user']['is_admin']) ? $_SESSION['user']['is_admin'] : 0;

// ============================================
// Detect AJAX request
// Search is only applied on AJAX requests, NOT on initial page load.
// This prevents the table from being pre-filtered after a page reload.
// ============================================
$isAjax = (
  !empty($_SERVER['HTTP_X_REQUESTED_WITH']) &&
  strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest'
);

// ============================================
// EXPORT DATA ENDPOINT
// Returns ALL records within the given filter criteria.
// This bypasses pagination so exports include every matching record.
// ============================================
if (isset($_GET['export_data']) && $_GET['export_data'] == '1') {
  header('Content-Type: application/json');

  $exportWhere = [];

  if ($isAdmin && $showDeleted) {
    // Admin viewing all items including deleted - no is_deleted filter
  } else {
    $exportWhere[] = "is_deleted = 0";
  }

  $exportWhereClause = !empty($exportWhere) ? 'WHERE ' . implode(' AND ', $exportWhere) : '';

  // Fetch ALL matching office order records (no LIMIT/OFFSET)
  $allOfficeOrders = $db->query(
    "SELECT id, order_number, office, particular, date_signed, document_file, comment, is_deleted
         FROM office_orders
         $exportWhereClause
         ORDER BY date_signed DESC, order_number DESC",
    []
  )->get();

  echo json_encode([
    'success' => true,
    'officeOrders' => $allOfficeOrders
  ]);
  exit;
}

// Pagination parameters
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$perPage = 10;
$offset = ($page - 1) * $perPage;

// Search parameter - ONLY applied on AJAX requests
$search = '';
if ($isAjax && isset($_GET['search'])) {
  $search = trim($_GET['search']);
}

// If not AJAX and page param is present, ignore it (fresh start)
if (!$isAjax && isset($_GET['page'])) {
  $page = 1;
  $offset = 0;
}

// Build the base query
$whereConditions = [];
$params = [];

if ($isAdmin && $showDeleted) {
  // Admin viewing all items including deleted - no is_deleted filter
} else {
  // Regular user or admin not showing deleted items
  $whereConditions[] = "is_deleted = 0";
}

// Add search condition if search term exists
if (!empty($search)) {
  $whereConditions[] = "(order_number LIKE :search
        OR office LIKE :search
        OR particular LIKE :search
        OR date_signed LIKE :search
        OR comment LIKE :search)";
  $params['search'] = '%' . $search . '%';
}

$whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';

// Get total count for pagination
$countQuery = "SELECT COUNT(*) as total FROM office_orders $whereClause";
$totalResult = $db->query($countQuery, $params)->get();
$totalRecords = $totalResult[0]['total'] ?? 0;
$totalPages = ceil($totalRecords / $perPage);

// Ensure current page is within bounds
if ($page > $totalPages && $totalPages > 0) {
  $page = $totalPages;
  $offset = ($page - 1) * $perPage;
} elseif ($totalPages == 0) {
  $page = 1;
  $offset = 0;
}

// Get paginated records
$dataQuery = "SELECT id, order_number, office, particular, date_signed, document_file, comment, is_deleted
              FROM office_orders
              $whereClause
              ORDER BY date_signed DESC, order_number DESC
              LIMIT $perPage OFFSET $offset";
$officeOrders = $db->query($dataQuery, $params)->get();

// Pagination info for the view
$pagination = [
  'current_page' => $page,
  'per_page' => $perPage,
  'total_records' => $totalRecords,
  'total_pages' => $totalPages,
  'offset' => $offset,
  'search' => $search
];

view("/user/office-orders/index.view.php", [
  'heading' => 'Office Orders',
  'officeOrders' => $officeOrders,
  'showDeleted' => $showDeleted,
  'isAdmin' => $isAdmin,
  'pagination' => $pagination,
]);