<?php
// /controllers/ordinance/appropriation/index.php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

$ordinances = $db->query('SELECT * FROM appropriation WHERE is_deleted = 0')->get();

view("/user/legislations/ordinance/appropriation/index.view.php", [
  'heading' => 'Appropriation Ordinance',
  'ordinances' => $ordinances,
]);