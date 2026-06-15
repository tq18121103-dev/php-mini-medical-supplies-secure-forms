<?php

namespace App\Controllers;

class AuthController
{
    private array $users;

    public function __construct()
    {
        $this->users = [
            'student@example.com' => [
                'id' => 1,
                'name' => 'Nguyen Van Student',
                'role' => 'staff',
                'password_hash' => password_hash('123456', PASSWORD_DEFAULT),
            ],
        ];
    }

    public function login(): void
    {
        $old = flash_get('old', []);
        $errors = flash_get('errors', []);

        require __DIR__ . '/../../views/auth/login.php';
    }

    public function handleLogin(): void
    {
        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        $errors = [];

        if ($email === '') {
            $errors['email'] = 'Vui lòng nhập email.';
        } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Email không đúng định dạng.';
        }

        if ($password === '') {
            $errors['password'] = 'Vui lòng nhập password.';
        }

        $user = $this->users[$email] ?? null;

        if (empty($errors)) {
            if (!$user || !password_verify($password, $user['password_hash'])) {
                $errors['_global'] = 'Email hoặc password không đúng.';
            }
        }

        if (!empty($errors)) {
            flash_set('errors', $errors);
            flash_set('old', ['email' => $email]);
            redirect('/login');
        }

        session_regenerate_id(true);

        $_SESSION['user_id'] = $user['id'];
        $_SESSION['email'] = $email;
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        $_SESSION['login_at'] = date('Y-m-d H:i:s');
        $_SESSION['last_activity_at'] = time();
        $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? '';

        flash_set('success', 'Đăng nhập thành công. Session ID đã được regenerate sau login.');

        redirect('/dashboard');
    }

    public function logout(): void
    {
        logout_clean();

        session_start();
        flash_set('error', 'Bạn đã logout hoặc phiên đã hết hạn. Vui lòng đăng nhập lại.');

        redirect('/login');
    }
}