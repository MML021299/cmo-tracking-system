<?php

use Core\App;
use Core\Database;
// use Core\Validator;

$db = App::resolve(Database::class);

dd($_POST);

$errors = [];

date_default_timezone_set('Asia/Manila');

$currentDateTime = date('Y-m-d h:i A');

$action_taken = strtoupper($_POST['action_taken']);

$no_office = ['RECORDED', 'FILE COPY'];

if (!in_array($action_taken, $no_office)) {
  $action_taken = strtoupper($_POST['action_taken'] . ' ' . $_POST['office']);
}

$user = $db->query("SELECT first_name, last_name FROM users WHERE id = :id", [
  'id' => $_SESSION['user']['user_id']
])->get();

$db->query('UPDATE communication SET action_taken = :action_taken WHERE id = :id', [
  'id' => $_POST['id'],
  'action_taken' => $action_taken // Action Taken
]);

$db->query(
  "INSERT INTO history (date_processed, action_taken, received_by, document_type, reference_code, comment, office, time_processed, user, communication_id) 
  VALUES (:date_processed, :action_taken, :received_by, :document_type, :reference_code, :comment, :office, :time_processed, :user, :communication_id)",
  [
    'date_processed' => $_POST['date_processed'],
    'received_by' => strtoupper($_POST['received_by']),
    'document_type' => strtoupper($_POST['document_type']),
    'reference_code' => strtoupper($_POST['reference_code']),
    'action_taken' => strtoupper($_POST['action_taken']) === 'ROUTED' ? strtoupper($_POST['action_taken']) : $action_taken,
    'comment' => strtoupper($_POST['comment']),
    'office' => strtoupper($_POST['office']),
    'time_processed' => strtoupper($_POST['time_processed']),
    // 'user' => $_SESSION['user']['user_id'],
    'user' => strtoupper($user[0]['first_name'] . ' ' . $user[0]['last_name']),
    'communication_id' => $_POST['id']
  ]
);

$_SESSION['toast_success'] = 'Item updated successfully!';

exit;