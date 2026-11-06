<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

$communication = $db->query('SELECT * FROM communication WHERE is_deleted = 0')->get();

// dd($communication[0]['user']);

// $user = $db->query('SELECT first_name, last_name FROM users WHERE id = :id', [
//     'id' => $communication[0]['user']
// ])->get();

// dd($user);

view("/user/communication.view.php", [
    'heading' => 'Communication',
    'communication' => $communication,
]);
