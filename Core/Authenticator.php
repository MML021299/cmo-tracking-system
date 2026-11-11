<?php

namespace Core;

class Authenticator {
    public function attempt($username, $password) {
        $user = App::resolve(Database::class)->query('SELECT * FROM users WHERE username = :username', [
            'username' => $username
        ])->find();

        if ($user && $user['is_active']) {
            if (password_verify($password, $user['password'])) {
                $this->login([
                    'username' => $username,
                    'id' => $user['id'],
                    'is_admin' => $user['is_admin']
                ]);
            
                return true;
            }
        }

        return false;
    }

    public function login($user) {
        session_regenerate_id(true);

        $_SESSION['user'] = [
            'username' => $user['username'],
            'user_id' => $user['id'],
            'is_admin' => $user['is_admin']
        ];

        // Rotate CSRF token on login
        \Core\Csrf::rotate();
    }

    public function logout() {
        Session::destroy();
    }
}