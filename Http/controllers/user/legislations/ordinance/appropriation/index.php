<?php
// /controllers/ordinance/appropriation/index.php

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
    "SELECT * FROM appropriation WHERE is_deleted = 0"
  )->get();

  echo json_encode([
    'success' => true,
    'ordinances' => $allOrdinances
  ]);
  exit;
}

// Helper function to extract sortable value from ordinance number
function getSortableOrdinanceValue($orderNumber)
{
  // Extract series year (S. YYYY) or use '0000' if not found
  preg_match('/S\.\s*(\d{4})/i', $orderNumber, $seriesMatch);
  $seriesYear = $seriesMatch ? $seriesMatch[1] : '0000';

  // Extract ordinance number (digits after NO.)
  preg_match('/NO\.\s*(\d+)/i', $orderNumber, $numberMatch);
  $ordinanceNumber = $numberMatch ? str_pad($numberMatch[1], 4, '0', STR_PAD_LEFT) : '0000';

  return $seriesYear . $ordinanceNumber;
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

// Build the base query - appropriation ordinances are always filtered by is_deleted = 0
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

// ============================================
// Fetch ALL matching records, then sort in PHP using the custom
// ordinance-number ordering (series year first, then ordinance number).
// This mirrors the original controller's sort logic. Pagination is applied
// AFTER the PHP sort so page ordering stays consistent.
// ============================================
$allOrdinances = $db->query(
  "SELECT * FROM appropriation $whereClause",
  $params
)->get();

// Sort the ordinances using usort with custom comparison
usort($allOrdinances, function ($a, $b) {
  $valueA = getSortableOrdinanceValue($a['order_number']);
  $valueB = getSortableOrdinanceValue($b['order_number']);

  // Sort descending (latest series first, then highest ordinance number)
  return strcmp($valueB, $valueA);
});

// Total count after filtering
$totalRecords = count($allOrdinances);
$totalPages = ceil($totalRecords / $perPage);

// Ensure current page is within bounds
if ($page > $totalPages && $totalPages > 0) {
  $page = $totalPages;
  $offset = ($page - 1) * $perPage;
} elseif ($totalPages == 0) {
  $page = 1;
  $offset = 0;
}

// Slice the sorted array for the current page
$ordinances = array_slice($allOrdinances, $offset, $perPage);

// Pagination info for the view
$pagination = [
  'current_page' => $page,
  'per_page' => $perPage,
  'total_records' => $totalRecords,
  'total_pages' => $totalPages,
  'offset' => $offset,
  'search' => $search
];

view("/user/legislations/ordinance/appropriation/index.view.php", [
  'heading' => 'Appropriation Ordinance',
  'ordinances' => $ordinances,
  'isAdmin' => $isAdmin,
  'pagination' => $pagination,
]);