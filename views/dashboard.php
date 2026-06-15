<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - Lab04</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <main class="container">
        <?php if ($success = flash_get('success')): ?>
            <div class="alert success"><?= h($success) ?></div>
        <?php endif; ?>

        <h1>Dashboard</h1>

        <div class="card">
            <h2>Session Status</h2>
            <p><strong>User ID:</strong> <?= h($_SESSION['user_id'] ?? '') ?></p>
            <p><strong>Email:</strong> <?= h($_SESSION['email'] ?? '') ?></p>
            <p><strong>Role:</strong> <?= h($_SESSION['role'] ?? '') ?></p>
            <p><strong>Login at:</strong> <?= h($_SESSION['login_at'] ?? '') ?></p>
            <p><strong>Last activity:</strong> <?= h((string) ($_SESSION['last_activity_at'] ?? '')) ?></p>
        </div>

        <form method="post" action="/logout">
            <button type="submit" class="btn danger">Logout</button>
        </form>

        <p>
            <a href="/">Home</a> |
            <a href="/supplies">Supplies</a> |
            <a href="/session-demo">Session demo</a>
        </p>
    </main>
</body>
</html>