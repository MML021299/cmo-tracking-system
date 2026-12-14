<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

// Check if user is admin
$isAdmin = $_SESSION['user']['is_admin'] ?? false;

// Check if we should show deleted items (admin only)
$showDeleted = isset($_GET['show_deleted']) && $_GET['show_deleted'] == '1' && $isAdmin;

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
// Returns ALL records (with history) within the given date range.
// This bypasses pagination so exports include every matching record.
// ============================================
if (isset($_GET['export_data']) && $_GET['export_data'] == '1') {
    header('Content-Type: application/json');

    $dateFrom = isset($_GET['date_from']) ? trim($_GET['date_from']) : '';
    $dateTo   = isset($_GET['date_to']) ? trim($_GET['date_to']) : '';

    $exportWhere = [];
    $exportParams = [];

    if ($isAdmin && $showDeleted) {
        // Admin viewing all items including deleted - no is_deleted filter
    } else {
        $exportWhere[] = "is_deleted = 0";
    }

    if (!empty($dateFrom)) {
        $exportWhere[] = "date_created >= :date_from";
        $exportParams['date_from'] = $dateFrom . ' 00:00:00';
    }

    if (!empty($dateTo)) {
        $dateToExclusive = (new DateTimeImmutable($dateTo))
            ->modify('+1 day')
            ->format('Y-m-d 00:00:00');

        $exportWhere[] = "date_created < :date_to";
        $exportParams['date_to'] = $dateToExclusive;
    }

    $exportWhereClause = !empty($exportWhere) ? 'WHERE ' . implode(' AND ', $exportWhere) : '';

    // Fetch ALL matching communication records (no LIMIT/OFFSET)
    $allCommunication = $db->query(
        "SELECT * FROM communication $exportWhereClause ORDER BY date_created DESC",
        $exportParams
    )->get();

    // Fetch history records for ALL these communication items
    $allHistories = [];
    $allIds = array_column($allCommunication, 'id');

    if (!empty($allIds)) {
        $placeholders = implode(',', array_fill(0, count($allIds), '?'));

        $historiesData = $db->query(
            "SELECT * FROM history 
             WHERE communication_id IN ($placeholders) 
             AND document_type = 'REPLY'
             ORDER BY communication_id ASC, id ASC",
            $allIds
        )->get();

        foreach ($historiesData as $history) {
            $commId = $history['communication_id'];
            if (!isset($allHistories[$commId])) {
                $allHistories[$commId] = [];
            }
            $allHistories[$commId][] = $history;
        }
    }

    echo json_encode([
        'success' => true,
        'communication' => $allCommunication,
        'histories' => $allHistories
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
    $whereConditions[] = "(DATE(date_created) LIKE :search 
        OR reference_code LIKE :search 
        OR document_type LIKE :search 
        OR office LIKE :search 
        OR particular LIKE :search 
        OR receiver LIKE :search 
        OR action_taken LIKE :search)";
    $params['search'] = '%' . $search . '%';
}

$whereClause = !empty($whereConditions) ? 'WHERE ' . implode(' AND ', $whereConditions) : '';

// Get total count for pagination
$countQuery = "SELECT COUNT(*) as total FROM communication $whereClause";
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
$dataQuery = "SELECT * FROM communication $whereClause ORDER BY date_created DESC LIMIT $perPage OFFSET $offset";
$communication = $db->query($dataQuery, $params)->get();

// Get all active receiver options for dropdowns, sorted alphabetically
$receiverOptions = $db->query("
    SELECT receiver_name 
    FROM communication_receiver_options
    ORDER BY receiver_name ASC
")->get();

// Fetch history records for the current page's communication items
$communicationIds = array_column($communication, 'id');
$histories = [];

if (!empty($communicationIds)) {
    // Create placeholders for the IN clause
    $placeholders = implode(',', array_fill(0, count($communicationIds), '?'));

    // Fetch all history records for these communication IDs
    $historiesData = $db->query(
        "SELECT * FROM history 
         WHERE communication_id IN ($placeholders) 
         AND document_type = 'REPLY'
         ORDER BY communication_id ASC, id ASC",
        $communicationIds
    )->get();

    // Group history records by communication_id
    foreach ($historiesData as $history) {
        $commId = $history['communication_id'];
        if (!isset($histories[$commId])) {
            $histories[$commId] = [];
        }
        $histories[$commId][] = $history;
    }
}

// Pagination info for the view
$pagination = [
    'current_page' => $page,
    'per_page' => $perPage,
    'total_records' => $totalRecords,
    'total_pages' => $totalPages,
    'offset' => $offset,
    'search' => $search
];

view("/user/communication/index.view.php", [
    'heading' => 'Communication',
    'communication' => $communication,
    'histories' => $histories,
    'isAdmin' => $isAdmin,
    'showDeleted' => $showDeleted,
    'receiverOptions' => $receiverOptions,
    'pagination' => $pagination
]);