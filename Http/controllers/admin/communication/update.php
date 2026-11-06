<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

$errors = [];

date_default_timezone_set('Asia/Manila');

$currentDateTime = date('Y-m-d h:i A');

$action_taken = strtoupper($_POST['action_taken']);

$no_office = ['RECORDED', 'FILE COPY'];

if (!in_array($action_taken, $no_office)) {
  $action_taken = strtoupper($_POST['action_taken'] . ' ' . $_POST['office']);
}

$user = $db->query("SELECT first_name, last_name FROM users WHERE id = :id", [
  'id' => $_SESSION['user']['user_id']
])->get();

$db->query('UPDATE communication SET action_taken = :action_taken WHERE id = :id', [
  'id' => $_POST['id'],
  'action_taken' => $action_taken // Action Taken
]);

// Get the latest history record for this communication to calculate processing time
$latestHistory = $db->query(
  "SELECT date_processed, time_processed 
   FROM history 
   WHERE communication_id = :communication_id 
   ORDER BY id DESC 
   LIMIT 1",
  [
    'communication_id' => $_POST['id']
  ]
)->get();

$processingTime = '-----'; // Default value for first update

// Calculate processing time if there's a previous history record
if (!empty($latestHistory)) {
  $previousDate = $latestHistory[0]['date_processed'] ?? '';
  $previousTime = $latestHistory[0]['time_processed'] ?? '';

  if (!empty($previousDate) && !empty($previousTime)) {
    // Get the current update date and time
    $currentDate = $_POST['date_processed'] ?? '';
    $currentTime = $_POST['time_processed'] ?? '';

    if (!empty($currentDate) && !empty($currentTime)) {
      try {
        // Convert time formats to 24-hour format for calculation
        $convertTo24Hour = function ($time12Hour) {
          $time = trim($time12Hour);
          // Check if already in 24-hour format
          if (strpos($time, 'AM') === false && strpos($time, 'PM') === false) {
            // Assume it's already in 24-hour format
            return $time;
          }

          // Convert 12-hour format to 24-hour format
          $time = strtoupper($time);
          $parts = explode(' ', $time);
          $timePart = $parts[0];
          $period = $parts[1] ?? 'AM';

          list($hour, $minute) = explode(':', $timePart);
          $hour = (int)$hour;
          $minute = (int)$minute;

          if ($period == 'PM' && $hour < 12) {
            $hour += 12;
          }
          if ($period == 'AM' && $hour == 12) {
            $hour = 0;
          }

          return sprintf('%02d:%02d:00', $hour, $minute);
        };

        $previousTime24 = $convertTo24Hour($previousTime);
        $currentTime24 = $convertTo24Hour($currentTime);

        // Create DateTime objects
        $previousDateTime = DateTime::createFromFormat('Y-m-d H:i:s', $previousDate . ' ' . $previousTime24);
        $currentDateTime = DateTime::createFromFormat('Y-m-d H:i:s', $currentDate . ' ' . $currentTime24);

        // Calculate the difference
        if ($previousDateTime && $currentDateTime) {
          $interval = $previousDateTime->diff($currentDateTime);

          // Format the processing time
          $days = $interval->d;
          $hours = $interval->h;
          $minutes = $interval->i;

          // Calculate total minutes for easier comparison
          $totalMinutes = ($days * 24 * 60) + ($hours * 60) + $minutes;

          if ($totalMinutes <= 0) {
            $processingTime = '0 minutes';
          } else if ($days > 0) {
            $processingTime = $days . ' day' . ($days > 1 ? 's' : '') . ' ' . $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ' . $minutes . ' minute' . ($minutes > 1 ? 's' : '');
          } elseif ($hours > 0) {
            $processingTime = $hours . ' hour' . ($hours > 1 ? 's' : '') . ' ' . $minutes . ' minute' . ($minutes > 1 ? 's' : '');
          } else {
            $processingTime = $minutes . ' minute' . ($minutes > 1 ? 's' : '');
          }
        }
      } catch (Exception $e) {
        // If there's an error in calculation, default to '-----'
        error_log("Error calculating processing time: " . $e->getMessage());
        $processingTime = '-----';
      }
    }
  }
}

// Debug logging
error_log("Processing time calculated: " . $processingTime);
error_log("Previous date/time: " . ($previousDate ?? 'none') . ' ' . ($previousTime ?? 'none'));
error_log("Current date/time: " . ($_POST['date_processed'] ?? 'none') . ' ' . ($_POST['time_processed'] ?? 'none'));

$db->query(
  "INSERT INTO history (date_processed, action_taken, received_by, document_type, reference_code, comment, office, time_processed, processing_time, user, communication_id) 
  VALUES (:date_processed, :action_taken, :received_by, :document_type, :reference_code, :comment, :office, :time_processed, :processing_time, :user, :communication_id)",
  [
    'date_processed' => $_POST['date_processed'],
    'received_by' => strtoupper($_POST['received_by']),
    'document_type' => strtoupper($_POST['document_type']),
    'reference_code' => strtoupper($_POST['reference_code']),
    'action_taken' => strtoupper($_POST['action_taken']) === 'ROUTED' || strtoupper($_POST['action_taken']) === 'FOR APPROPRIATE ACTION' ? strtoupper($_POST['action_taken']) : $action_taken,
    'comment' => strtoupper($_POST['comment']),
    'office' => strtoupper($_POST['office']),
    'time_processed' => strtoupper($_POST['time_processed']),
    'processing_time' => $processingTime, // Add calculated processing time
    'user' => strtoupper($user[0]['first_name'] . ' ' . $user[0]['last_name']),
    'communication_id' => $_POST['id']
  ]
);

// Return JSON response for AJAX
header('Content-Type: application/json');
echo json_encode(
  [
    'success' => true,
    // 'action_taken' => strtoupper($_POST['action_taken']) === 'ROUTED' ? strtoupper($_POST['action_taken']) : $action_taken,
    'action_taken' => $action_taken,
    'message' => 'Item updated successfully'
  ]
);
exit;