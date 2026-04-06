<?php

namespace Core\middleware;

class Auth
{
    public function handle()
    {
        if (! $_SESSION['user'] ?? false) {
            header('location: /');
            exit();
        }

        // if ($_SESSION['user']['is_admin'] === 1) {
        //     abort($code = 403);
        //     // header('location: /dashboard');
        //     // exit();
        // }
    }
}
