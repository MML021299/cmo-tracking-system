<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

// Check if user is admin
$isAdmin = $_SESSION['user']['is_admin'] ?? false;

// Check if we should show deleted items (admin only)
$showDeleted = isset($_GET['show_deleted']) && $_GET['show_deleted'] == '1' && $isAdmin;

if ($isAdmin && $showDeleted) {
    // Admin viewing all items including deleted
    $communication = $db->query('SELECT * FROM communication ORDER BY date_created DESC')->get();
} else {
    // Regular user or admin not showing deleted items
    $communication = $db->query('SELECT * FROM communication WHERE is_deleted = 0 ORDER BY date_created DESC')->get();
}

// Get all active receiver options for dropdowns, sorted alphabetically
$receiverOptions = $db->query("
    SELECT receiver_name 
    FROM communication_receiver_options
    ORDER BY receiver_name ASC
")->get();

// Fetch history records for ALL communication items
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

view("/user/communication/index.view.php", [
    'heading' => 'Communication',
    'communication' => $communication,
    'histories' => $histories,
    'isAdmin' => $isAdmin,
    'showDeleted' => $showDeleted,
    'receiverOptions' => $receiverOptions,
]);