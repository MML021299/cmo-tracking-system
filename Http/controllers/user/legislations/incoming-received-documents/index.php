<?php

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
// Returns ALL records (not paginated) so the PDF export includes every record.
// ============================================
if (isset($_GET['export_data']) && $_GET['export_data'] == '1') {
  header('Content-Type: application/json');

  $allDocuments = $db->query(
    "SELECT * FROM incoming_received_documents WHERE is_deleted = 0 ORDER BY date_received DESC, id DESC"
  )->get();

  echo json_encode([
    'success' => true,
    'documents' => $allDocuments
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

// Build the base query - only non-deleted records
$whereConditions = ["is_deleted = 0"];
$params = [];

// Add search condition if search term exists
if (!empty($search)) {
  $whereConditions[] = "(date_received LIKE :search
        OR reference_code_incoming LIKE :search
        OR office LIKE :search
        OR subject LIKE :search
        OR action_taken LIKE :search
        OR reference_code_outgoing LIKE :search
        OR remarks LIKE :search)";
  $params['search'] = '%' . $search . '%';
}

$whereClause = 'WHERE ' . implode(' AND ', $whereConditions);

// Get total count for pagination
$countQuery = "SELECT COUNT(*) as total FROM incoming_received_documents $whereClause";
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

// Get paginated records - order by date_received DESC (newest first)
$dataQuery = "SELECT * FROM incoming_received_documents
              $whereClause
              ORDER BY date_received DESC, id DESC
              LIMIT $perPage OFFSET $offset";
$documents = $db->query($dataQuery, $params)->get();

// Pagination info for the view
$pagination = [
  'current_page' => $page,
  'per_page' => $perPage,
  'total_records' => $totalRecords,
  'total_pages' => $totalPages,
  'offset' => $offset,
  'search' => $search
];

view("/user/legislations/incoming-received-documents/index.view.php", [
  'heading' => 'Incoming Received Documents',
  'documents' => $documents,
  'isAdmin' => $isAdmin,
  'pagination' => $pagination,
]);