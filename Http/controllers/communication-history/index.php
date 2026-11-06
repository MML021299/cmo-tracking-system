<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

// dd($_GET);

$history = $db->query("SELECT * FROM history WHERE communication_id = :id", [
  'id' => $_GET['id']
])->get();

// dd($history);

view("/user/communication-history.view.php", [
  // 'heading' => 'Communication',
  'history' => $history,
]);
