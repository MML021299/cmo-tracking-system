<?php

use Core\App;
use Core\Database;
use Core\Validator;

// find corresponding note
$db = App::resolve(Database::class);

// $currentUserId = 3;
$errors = [];

date_default_timezone_set('Asia/Manila');

$currentDateTime = date('Y-m-d h:i A');

// $communication = $db->query('select * from communication where id = :id', [
//   'id' => $_POST['id']
// ])->findOrFail();

// // authorize current user
// authorize($note['user_id'] === $currentUserId);

// // validate the form
// if (! Validator::string($_POST['body'], 1, 1000)) {
//     $errors['body'] = 'A body of no more than 1000 characters is required.';
// }

// // if no validation error, update
// if (count($errors)) {
//     return view("notes/edit.view.php", [
//         'heading' => 'Edit Note',
//         'note' => $note,
//         'errors' => $errors
//     ]);
// }

// dd($_POST);

$user = $db->query('SELECT first_name, last_name FROM users WHERE id = :id', [
  'id' => $_SESSION['user']['user_id']
])->get();

$db->query('UPDATE communication SET status = :status, comment = :comment WHERE id = :id', [
  'id' => $_POST['id'],
  'status' => $_POST['status'], // Action Taken
  'comment' => $_POST['comment']
]);

$db->query(
  'INSERT INTO history (date_processed, action_taken, received_by, comment, time_processed, user, communication_id) 
  VALUES (:date_processed, :action_taken, :received_by, :comment, :time_processed, :user, :communication_id)',
  [
    'date_processed' => $_POST['date_processed'],
    'received_by' => $_POST['received_by'],
    'action_taken' => $_POST['status'], // Action Taken
    'comment' => $_POST['comment'],
    'time_processed' => $_POST['time_processed'],
    // 'user' => $_SESSION['user']['user_id'],
    'user' => $user[0]['first_name'] . ' ' . $user[0]['last_name'],
    'communication_id' => $_POST['id']
  ]
);

// header('location: /dashboard-admin');
header('location: /communication');
die();
