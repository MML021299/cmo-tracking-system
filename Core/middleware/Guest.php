<?php

namespace Core\middleware;

class Guest
{
    public function handle()
    {
        if ($_SESSION['user'] ?? false) {
            if (!$_SESSION['user']['is_admin']) {
                header('location: /dashboard');
                exit();
            } else {
                header('location: /dashboard-admin');
                exit();
            }
        }
    }
}
