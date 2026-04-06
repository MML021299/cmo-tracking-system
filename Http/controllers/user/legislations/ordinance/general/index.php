<?php
// /controllers/ordinance/general/index.php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);


$ordinances = $db->query('SELECT * FROM general WHERE is_deleted = 0')->get();

view("/user/legislations/ordinance/general/index.view.php", [
  'heading' => 'General Ordinance',
  'ordinances' => $ordinances,
]);
