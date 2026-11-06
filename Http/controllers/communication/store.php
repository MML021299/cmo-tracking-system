<?php

use Core\App;
use Core\Database;
use Core\Validator;

$db = App::resolve(Database::class);

// dd($_SESSION['user']['user_id']);

date_default_timezone_set('Asia/Manila');

$currentDateTime = date('Y-m-d h:i A');

$dateTime = $_POST['date'] . ' ' . $_POST['time'];

// dd($currentDateTime);

$user = $db->query('SELECT first_name, last_name FROM users WHERE id = :id', [
  'id' => $_SESSION['user']['user_id']
])->get();

// dd($user[0]['first_name'] . " " . $user[0]['last_name']);
// dd($_POST);

$communication = $db->query(
  'INSERT INTO communication (date_created, receiver, document_type, office, particular, status, comment, user, is_deleted) 
  VALUES (:date_created, :receiver, :document_type, :office, :particular, :status, :comment, :user, :is_deleted)',
  [
    // 'date_created' => $currentDateTime,
    'date_created' => $dateTime,
    'receiver' => $_POST['receiver'],
    'document_type' => $_POST['document'],
    'office' => $_POST['office'],
    'particular' => $_POST['particular'],
    // 'status' => $_POST['status'], // Action Taken
    'status' => 'Created', // Action Taken
    'comment' => $_POST['comment'],
    // 'user' => $_SESSION['user']['user_id'],
    'user' => $user[0]['first_name'] . ' ' . $user[0]['last_name'],
    'is_deleted' => false
  ]
);

// dd($communication);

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
