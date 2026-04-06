<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

// Get POST data
$history_id = $_POST['history_id'] ?? null;
$communication_id = $_POST['communication_id'] ?? null;
$is_latest = $_POST['is_latest'] ?? false;

// Validate required data
if (!$history_id || !$communication_id) {
  http_response_code(400);
  header('Content-Type: application/json');
  echo json_encode([
    'success' => false,
    'message' => 'Missing required data'
  ]);
  exit;
}

try {
  // Disable for now
  // // Get the history record before deletion to check if it's latest
  // $historyRecord = $db->query("SELECT * FROM history WHERE id = :id", [
  //   'id' => $history_id
  // ])->findOrFail();

  // Check if this is the latest history record for this communication
  $latestHistory = $db->query(
    "SELECT * FROM history 
         WHERE communication_id = :communication_id 
         ORDER BY id DESC 
         LIMIT 1",
    [
      'communication_id' => $communication_id
    ]
  )->find();

  // Start transaction
  // $db->beginTransaction();

  // Delete the history record
  $db->query("DELETE FROM history WHERE id = :id", [
    'id' => $history_id
  ]);

  $newLatestAction = null;

  // If we deleted the latest record, update the main communication table
  if ($is_latest && $latestHistory && $latestHistory['id'] == $history_id) {
    // Get the new latest history record after deletion
    $newLatest = $db->query(
      "SELECT * FROM history 
             WHERE communication_id = :communication_id 
             ORDER BY id DESC 
             LIMIT 1",
      [
        'communication_id' => $communication_id
      ]
    )->find();

    if ($newLatest) {
      $newLatestAction = $newLatest['action_taken'];

      // Update the main communication table with the new latest action_taken
      $db->query(
        "UPDATE communication SET action_taken = :action_taken WHERE id = :id",
        [
          'action_taken' => $newLatestAction,
          'id' => $communication_id
        ]
      );
    } else {
      // If no history records remain, set action_taken to ''
      $db->query(
        "UPDATE communication SET action_taken = :action_taken WHERE id = :id",
        [
          'action_taken' => '',
          'id' => $communication_id
        ]
      );
      $newLatestAction = '';
    }
  }

  // Commit transaction
  // $db->commit();

  // Return success response
  header('Content-Type: application/json');
  echo json_encode([
    'success' => true,
    'message' => 'History record deleted successfully',
    'newLatestAction' => $newLatestAction
  ]);
} catch (Exception $e) {
  // // Rollback transaction on error
  // if ($db->inTransaction()) {
  //   $db->rollBack();
  // }

  http_response_code(500);
  header('Content-Type: application/json');
  echo json_encode([
    'success' => false,
    'message' => 'Error deleting history record: ' . $e->getMessage()
  ]);
}

exit;