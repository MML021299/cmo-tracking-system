<?php

use Core\App;
use Core\Database;
use Core\Validator;

// find corresponding note
$db = App::resolve(Database::class);

$currentUserId = $_SESSION['user']['user_id'];

$errors = [];

$communication = $db->query('select * from communication where id = :id', [
    'id' => $_POST['item_id']
])->findOrFail();

// authorize current user
authorize($communication['user'] === $currentUserId);
 
// // validate the form
// if (! Validator::string($_POST['body'], 1, 1000)) {
//     $errors['body'] = 'A body of no more than 1000 characters is required.';
// }

// // if no validation error, update
// if (count($errors)) {
//     return view("notes/edit.view.php", [
//         'heading' => 'Edit Note',
//         'note' => $communication,
//         'errors' => $errors
//     ]);
// }

$db->query('update communication set is_deleted = 1 where id = :id', [
  'id' => $_POST['item_id']
]);

header('location: /dashboard-admin');
die();