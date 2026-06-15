<?php

namespace App\Controllers;

class DashboardController
{
    public function index(): void
    {
        require_login();

        require __DIR__ . '/../../views/dashboard.php';
    }

    public function sessionDemo(): void
    {
        require_login();

        echo '<pre>';
        echo 'Logged in: yes' . PHP_EOL;
        echo 'User ID: ' . h($_SESSION['user_id'] ?? '') . PHP_EOL;
        echo 'Email: ' . h($_SESSION['email'] ?? '') . PHP_EOL;
        echo 'Role: ' . h($_SESSION['role'] ?? '') . PHP_EOL;
        echo 'Login at: ' . h($_SESSION['login_at'] ?? '') . PHP_EOL;
        echo 'Last activity at: ' . h((string) ($_SESSION['last_activity_at'] ?? '')) . PHP_EOL;
        echo 'Session name: ' . h(session_name()) . PHP_EOL;
        echo '</pre>';
    }
}