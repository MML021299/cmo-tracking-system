<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

$resolutions = $db->query('SELECT * FROM resolutions WHERE is_deleted = 0')->get();

view("/user/legislations/resolutions/index.view.php", [
  'heading' => 'Resolutions',
  'resolutions' => $resolutions,
]);
