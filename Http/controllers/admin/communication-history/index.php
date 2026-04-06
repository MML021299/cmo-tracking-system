<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

// dd($_GET);

$communication = $db->query("SELECT particular, office, date_created FROM communication WHERE id = :id", [
  'id' => $_GET['id']
])->get();

$history = $db->query("SELECT * FROM history WHERE communication_id = :id", [
  'id' => $_GET['id']
])->get();

// dd($history);

// Get all active receiver options for dropdowns, sorted alphabetically
$receiverOptions = $db->query("
    SELECT receiver_name 
    FROM communication_receiver_options
    ORDER BY receiver_name ASC
")->get();

view("/user/communication-history/index.view.php", [
  // 'heading' => 'Communication',
  'history' => $history,
  'particular' => $communication[0]['particular'],
  'office' => $communication[0]['office'],
  'date_created' => $communication[0]['date_created'],
  'receiverOptions' => $receiverOptions,
]);