<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

$communication = $db->query("SELECT * FROM communication")->get();

view('/admin/communication.view.php', [
    'heading' => 'Communication',
    'communication' => $communication,
]);
