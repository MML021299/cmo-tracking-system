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

dd($_POST);

$db->query('update communication set date_created = :date_created, receiver = :receiver, document_type = :document_type, 
  office = :office, particular = :particular, status = :status, comment = :comment, user = :user where id = :id', [
  'id' => $_POST['id'],
  'date_created' => $currentDateTime,
  'receiver' => $_POST['receiver'],
  'document_type' => $_POST['document'],
  'office' => $_POST['office'],
  'particular' => $_POST['particular'],
  'status' => $_POST['status'],
  'comment' => $_POST['comment'],
  'user' => $_POST['user']
]);

// $db->query(
//   'INSERT INTO history (date_processed, received_by, action_taken, comment, time_processed, user, communication_id) 
//   VALUES (:date_processed, :received_by, :action_taken, :comment, :time_processed, :user, :communication_id)',
//   [
//     'date_processed' => $currentDateTime,
//     'received_by' => $_POST['received_by'],
//     'action_taken' => $_POST['status'], // Action Taken
//     'comment' => $_POST['comment'],
//     'time_processed' => $currentDateTime,
//     'user' => $_SESSION['user']['user_id'],
//     'communication_id' => $_SESSION['communication_id']
//   ]
// );

header('location: /dashboard-admin');
die();