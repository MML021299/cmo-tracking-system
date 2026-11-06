<?php

use Core\App;
use Core\Database;
// use Core\Validator;

$db = App::resolve(Database::class);

// dd($_POST['value']);

$errors = [];

date_default_timezone_set('Asia/Manila');

$currentDateTime = date('Y-m-d h:i A');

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

// $db->query('update communication set date_created = :date_created, receiver = :receiver, document_type = :document_type, 
//   office = :office, particular = :particular, status = :status, comment = :comment, user = :user where id = :id', [
//   'id' => $_POST['id'],
//   'date_created' => $currentDateTime,
//   'receiver' => $_POST['receiver'],
//   'document_type' => $_POST['document'],
//   'office' => $_POST['office'],
//   'particular' => $_POST['particular'],
//   'status' => $_POST['status'],
//   'comment' => $_POST['comment'],
//   'user' => $_POST['user']
// ]);

// if ($_SESSION['user']['is_admin'] && parse_url($_SERVER['HTTP_REFERER'], PHP_URL_PATH) === '/dashboard-admin') {
//   header('location: /dashboard-admin');
// } else {
//   header('location: /communication');
// }

$column = $_POST['column'];

$value = $_POST['value'];

$id = $_POST['id'];

// $allowed = ['date_processed', 'comment', 'action_taken', 'reference_code', 'received_by', 'office', 'particular', 'document_type'];

// If latest history is edited
$allowed = ['action_taken'];

if ($_POST['isFirst'] && $_POST['multipleHistory']) {
  $allowed = ['office', 'received_by', 'document_type', 'reference_code', 'date_processed'];
}

if ($_POST['isFirst'] && !$_POST['multipleHistory']) {
  $allowed = ['action_taken', 'received_by', 'document_type', 'reference_code', 'office', 'date_processed'];
}

if (!in_array($column, $allowed)) {
  die('Invalid column name');
}

if ($column === 'date_processed') {
  $column = 'date_created';

  $commDateCreated = $db->query("SELECT date_created FROM communication WHERE id = :id", [
    'id' => $_POST['commId']
  ])->findOrFail();

  $value = $value . ' ' . substr($commDateCreated['date_created'], 11, 8);
}

if ($column === 'action_taken' && (strtoupper($value) === 'ROUTED' || strtoupper($value) === 'FOR APPROPRIATE ACTION')) {
  $history = $db->query("SELECT office FROM history WHERE id = :id", [
    'id' => $_POST['id']
  ])->findOrFail();

  $value = $value . ' ' . $history['office'];
}

// $sql = '';

// if ($_POST['column'] === 'received_by') {
//   // dd('yeeeessss');
//   $sql = "UPDATE communication SET receiver = :receiver WHERE id = :id";

//   $db->query($sql, [
//     'receiver' => strtoupper($_POST['value']),
//     'id' => $_POST['commId']
//   ]);
// } else {
//   // dd('nooooo');
//   $sql = "UPDATE communication SET $column = :value WHERE id = :id";

//   $db->query($sql, [
//     'value' => strtoupper($value),
//     'id' => $_POST['commId']
//   ]);
// }

if ($_POST['column'] === 'received_by') {
  $db->query("UPDATE communication SET receiver = :value WHERE id = :id", [
    'value' => strtoupper($value),
    'id' => $_POST['commId']
  ]);
} else {
  $db->query("UPDATE communication SET $column = :value WHERE id = :id", [
    'value' => strtoupper($value),
    'id' => $_POST['commId']
  ]);
}

header('Content-Type: application/json');
echo json_encode([
  'success' => true,
  'id' => $_POST['commId'], // communication id
  'column' => $_POST['column'],
  'value' => strtoupper($value)
]);

die();
