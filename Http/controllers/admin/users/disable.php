<?php

// dd($_POST);

use Core\App;
use Core\Database;

// find corresponding note
$db = App::resolve(Database::class);

$db->query("UPDATE users SET status = :status where id = :id", [
  'id' => $_POST['user_id'],
  'status' => 'Inactive',
]);

header('location: /dashboard-admin');
die();