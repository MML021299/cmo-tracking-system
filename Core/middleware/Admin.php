<?php

namespace Core\middleware;

class Admin
{
  public function handle()
  {
    // if ($_SESSION['user'] && $_SESSION['user']['is_admin'] === 1 ?? false) {
    //   header('location: /dashboard-admin');
    //   exit();
    // }

    if (!($_SESSION['user'] ?? false)) {
      header('location: /');
      exit();
    }

    // If user is not logged in OR not an admin
    // if (!($_SESSION['user'] ?? false) || $_SESSION['user']['is_admin'] != 1) {
    if ($_SESSION['user']['is_admin'] != 1) {
      abort($code = 403);
      // header('location: /dashboard');
      // exit();
    }
  }
}
