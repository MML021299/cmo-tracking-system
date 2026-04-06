<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

date_default_timezone_set('Asia/Manila');

$users = $db->query("SELECT * FROM users")->get();

$openModal = false;

view("/admin/users.view.php", [
  'heading' => 'Users',
  'users' => $users,
  'openModal' => $openModal
]);
