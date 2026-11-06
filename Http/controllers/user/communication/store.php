<?php

use Core\App;
use Core\Database;
use Core\Validator;

$db = App::resolve(Database::class);

// dd($_SESSION['user']['user_id']);

date_default_timezone_set('Asia/Manila');

$currentDateTime = date('Y-m-d h:i A');

// dd($currentDateTime);

$db->query(
  'INSERT INTO communication (date_created, receiver, document_type, office, particular, status, comment, user, is_deleted) 
  VALUES (:date_created, :receiver, :document_type, :office, :particular, :status, :comment, :user, :is_deleted)',
  [
    'date_created' => $currentDateTime,
    'receiver' => $_POST['receiver'],
    'document_type' => $_POST['document'],
    'office' => $_POST['office'],
    'particular' => $_POST['particular'],
    'status' => $_POST['status'],
    'comment' => $_POST['comment'],
    'user' => $_SESSION['user']['user_id'],
    'is_deleted' => false
  ]
);

header('location: /communication');
die();
