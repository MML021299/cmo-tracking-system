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
// Returns ALL records (not paginated) so exports include every record.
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

  $allEndorsements = $db->query(
    "SELECT * FROM endorsement_to_sp $exportWhereClause ORDER BY date DESC, id DESC"
  )->get();

  echo json_encode([
    'success' => true,
    'endorsements' => $allEndorsements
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
  $whereConditions[] = "LEFT(TRIM(`date`), 4) = :year";
  $params['year'] = $year;
}

// Add search condition if search term exists
if (!empty($search)) {
  $whereConditions[] = "(date LIKE :search
        OR particular LIKE :search
        OR date_received LIKE :search
        OR remarks LIKE :search)";
  $params['search'] = '%' . $search . '%';
}

$whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';

// Get total count for pagination
$countQuery = "SELECT COUNT(*) as total FROM endorsement_to_sp $whereClause";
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

// Get paginated records - order by date DESC (matching the original DataTable ordering)
$dataQuery = "SELECT * FROM endorsement_to_sp
              $whereClause
              ORDER BY date DESC, id DESC
              LIMIT $perPage OFFSET $offset";
$endorsements = $db->query($dataQuery, $params)->get();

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

// Pagination info for the view
$pagination = [
  'current_page' => $page,
  'per_page' => $perPage,
  'total_records' => $totalRecords,
  'total_pages' => $totalPages,
  'offset' => $offset,
  'search' => $search
];

view("/user/legislations/endorsement-to-sp/index.view.php", [
  'heading' => 'Endorsement to SP',
  'endorsements' => $processedEndorsements,
  'showDeleted' => $showDeleted,
  'isAdmin' => $isAdmin,
  'pagination' => $pagination,
]);