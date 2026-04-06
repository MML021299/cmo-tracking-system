<?php

use Core\App;
use Core\Database;
// use Core\Validator;

$db = App::resolve(Database::class);

$currentUserId = $_SESSION['user']['user_id'];

$errors = [];

$db->query("UPDATE resolutions SET is_deleted = 0 WHERE id = :id", [
  'id' => $_POST['item_id']
]);

$_SESSION['toast_success'] = 'Item restored successfully!';

// header('location: /office-orders');

exit;