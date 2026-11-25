<?php

use Core\App;
use Core\Database;

$db = App::resolve(Database::class);

// Inactive accounts are listed first so newly registered users awaiting activation are easy to spot.
$users = $db->query(
  "SELECT id, first_name, last_name, username, is_admin, is_active, last_activity
   FROM users
   ORDER BY is_active ASC, first_name ASC, last_name ASC"
)->get();

view("/admin/users/index.view.php", [
  'heading' => 'User Management',
  'users' => $users,
  'currentUserId' => (int) ($_SESSION['user']['user_id'] ?? 0),
]);