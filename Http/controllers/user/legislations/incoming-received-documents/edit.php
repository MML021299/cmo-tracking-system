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

// // authorize current user
// authorize($note['user_id'] === $currentUserId);

// // validate the form
// if (! Validator::string($_POST['body'], 1, 1000)) {
//     $errors['body'] = 'A body of no more than 1000 characters is required.';
// }

// // if no validation error, update
// if (count($errors)) {
//   return view("users.view.php", [
//     'heading' => 'Users',
//     // 'note' => $note,
//     'errors' => $errors
//   ]);
// }

// dd($_POST);

$uploadedFileName = $_POST['docFileTextEdit'];

if (!empty($_FILES['docFileEdit'])) {

  $file = $_FILES['docFileEdit'];

  // $allowed = ['pdf','doc','docx','jpg','jpeg','png'];
  $allowed = ['pdf'];
  $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

  // if (!in_array($extension, $allowed)) {
  //   $_SESSION['toast_error'] = "Invalid file type!";
  //   redirect('/communication');
  //   exit;
  // }

  if ($file['error'] === UPLOAD_ERR_OK) {

    // $newFileName = uniqid('EO_', true) . "." . $extension;
    $newFileName = strtoupper($_POST['orderNumber']) . "." . $extension;
    $uploadPath = base_path("public/uploads/legilations/received_documents/" . $newFileName);

    if (move_uploaded_file($file['tmp_name'], $uploadPath)) {
      $uploadedFileName = $newFileName;
    }
  }
}

$db->query(
  "UPDATE received_documents SET order_number = :order_number, date_signed = :date_signed, particular = :particular, 
  document_file = :document_file WHERE id = :id",
  [
    'id' => $_POST['id'],
    'order_number' => strtoupper($_POST['orderNumber']),
    'particular'  => strtoupper($_POST['particular']),
    'date_signed' => strtoupper($_POST['dateSigned']),
    // 'document_file' => !empty($_POST['docFileTextEdit']) ? $_POST['docFileTextEdit'] : $uploadedFileName
    'document_file' => $uploadedFileName
  ]
);

$_SESSION['toast_success'] = 'Item updated successfully!';

// header('location: /office-orders');
die();