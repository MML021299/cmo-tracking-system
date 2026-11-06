<?php

// use Core\App;
// use Core\Database;

// $db = App::resolve(Database::class);

// require base_path('Http/controllers/admin/communication/index.php');
// require base_path('Http/controllers/admin/users/index.php');

// $communication = $db->query('SELECT * FROM communication WHERE is_deleted = 0')->get();

view("/admin/dashboard.view.php", [
    'heading' => 'Dashboard Admin',
    // 'communication' => $communication,
    // 'users' => $users
]);