<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

// $currentUserId = 3;

// $note = $db->query('select * from users where id = :id', [
//     'id' => $_POST['id']
// ])->findOrFail();

// authorize($note['user_id'] === $currentUserId);

// dd($_POST);

$db->query("DELETE FROM users WHERE id = :id", [
  'id' => $_POST['item_id']
]);

header('location: /dashboard-admin');
exit();
