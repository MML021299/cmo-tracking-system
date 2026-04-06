<?php
// /controllers/legislations/ordinance/tax/index.php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

$ordinances = $db->query('SELECT * FROM tax WHERE is_deleted = 0')->get();

view("/user/legislations/ordinance/tax/index.view.php", [
  'heading' => 'Tax Ordinance',
  'ordinances' => $ordinances,
]);
