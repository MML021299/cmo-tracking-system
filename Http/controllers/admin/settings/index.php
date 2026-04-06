<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

date_default_timezone_set('Asia/Manila');

$users = $db->query("SELECT * FROM users")->get();

view('/admin/settings/index.view.php', [
    'heading' => 'Admin Settings',
    'users' => $users,
    // 'communication' => $communication,
]);
