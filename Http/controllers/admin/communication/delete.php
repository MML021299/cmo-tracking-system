<?php
// communication-delete.php
use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

// Check if request is AJAX
if (empty($_POST['item_id'])) {
    http_response_code(400);
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => 'Item ID is required']);
    exit;
}

$currentUserId = $_SESSION['user']['user_id'] ?? $_SESSION['user']['id'] ?? 0;
$itemId = $_POST['item_id'];

try {
    $communication = $db->query("SELECT * FROM communication WHERE id = :id AND is_deleted = 0", [
        'id' => $itemId
    ])->findOrFail();

    // Check if item exists and is not already deleted
    if (!$communication) {
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'error' => 'Item not found or already deleted']);
        exit;
    }

    // Soft delete - set is_deleted to 1 (true)
    $db->query("UPDATE communication SET is_deleted = 1 WHERE id = :id", [
        'id' => $itemId
    ]);

    // Return success response
    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => 'Item deleted successfully!',
        'deleted_id' => $itemId
    ]);
} catch (Exception $e) {
    // Log the error
    error_log("Delete error: " . $e->getMessage());

    // Return error response
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'error' => 'Database error occurred. Please try again.'
    ]);
}

exit;