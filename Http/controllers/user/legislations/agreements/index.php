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

  $exportWhere = [];

  if ($isAdmin && $showDeleted) {
    // Admin viewing all items including deleted - no is_deleted filter
  } else {
    $exportWhere[] = "is_deleted = 0";
  }

  $exportWhereClause = !empty($exportWhere) ? 'WHERE ' . implode(' AND ', $exportWhere) : '';

  $allAgreements = $db->query(
    "SELECT * FROM agreements $exportWhereClause"
  )->get();

  echo json_encode([
    'success' => true,
    'agreements' => $allAgreements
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

// Year filter - defaults to the current year, "all" disables it
$year = selected_year();
if ($year !== null) {
  $whereConditions[] = "LEFT(TRIM(date_signed), 4) = :year";
  $params['year'] = $year;
}

// Add search condition if search term exists
if (!empty($search)) {
  $whereConditions[] = "(agreements LIKE :search
        OR category LIKE :search
        OR date_signed LIKE :search
        OR comments LIKE :search)";
  $params['search'] = '%' . $search . '%';
}

$whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';

// Get total count for pagination
$countQuery = "SELECT COUNT(*) as total FROM agreements $whereClause";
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

// Get paginated records - order by date_signed DESC (matching the original DataTable ordering)
$dataQuery = "SELECT * FROM agreements
              $whereClause
              ORDER BY date_signed DESC, id DESC
              LIMIT $perPage OFFSET $offset";
$agreements = $db->query($dataQuery, $params)->get();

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

// Pagination info for the view
$pagination = [
  'current_page' => $page,
  'per_page' => $perPage,
  'total_records' => $totalRecords,
  'total_pages' => $totalPages,
  'offset' => $offset,
  'search' => $search
];

view("/user/legislations/agreements/index.view.php", [
  'heading' => 'Agreements',
  'agreements' => $processedAgreements,
  'showDeleted' => $showDeleted,
  'isAdmin' => $isAdmin ? 1 : 0,
  'pagination' => $pagination,
]);