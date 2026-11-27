<?php
// /controllers/ordinance/general/index.php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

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
// Returns ALL records (not paginated). Currently unused by the UI,
// but kept for parity with other modules and future use.
// ============================================
if (isset($_GET['export_data']) && $_GET['export_data'] == '1') {
  header('Content-Type: application/json');

  $allOrdinances = $db->query(
    "SELECT * FROM general WHERE is_deleted = 0 ORDER BY id DESC"
  )->get();

  echo json_encode([
    'success' => true,
    'ordinances' => $allOrdinances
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

// Build the base query - general ordinances are always filtered by is_deleted = 0
// (no admin "show deleted" toggle on this page yet)
$whereConditions = ["is_deleted = 0"];
$params = [];

// Year filter - defaults to the current year, "all" disables it
$year = selected_year();
if ($year !== null) {
  $whereConditions[] = "LEFT(TRIM(date_received), 4) = :year";
  $params['year'] = $year;
}

// Add search condition if search term exists
if (!empty($search)) {
  $whereConditions[] = "(order_number LIKE :search
        OR particular LIKE :search
        OR date_received LIKE :search
        OR comments LIKE :search)";
  $params['search'] = '%' . $search . '%';
}

$whereClause = 'WHERE ' . implode(' AND ', $whereConditions);

// Get total count for pagination
$countQuery = "SELECT COUNT(*) as total FROM general $whereClause";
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
$dataQuery = "SELECT * FROM general
              $whereClause
              ORDER BY id DESC
              LIMIT $perPage OFFSET $offset";
$ordinances = $db->query($dataQuery, $params)->get();

// Pagination info for the view
$pagination = [
  'current_page' => $page,
  'per_page' => $perPage,
  'total_records' => $totalRecords,
  'total_pages' => $totalPages,
  'offset' => $offset,
  'search' => $search
];

view("/user/legislations/ordinance/general/index.view.php", [
  'heading' => 'General Ordinance',
  'ordinances' => $ordinances,
  'isAdmin' => $isAdmin,
  'pagination' => $pagination,
]);