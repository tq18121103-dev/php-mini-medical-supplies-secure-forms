<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Login - Lab04</title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>
    <main class="container">
        <h1>Đăng nhập hệ thống</h1>
        <p>Tài khoản demo: <strong>student@example.com / 123456</strong></p>

        <?php if ($success = flash_get('success')): ?>
            <div class="alert success"><?= h($success) ?></div>
        <?php endif; ?>

        <?php if ($error = flash_get('error')): ?>
            <div class="alert error"><?= h($error) ?></div>
        <?php endif; ?>

        <?php if (!empty($errors['_global'])): ?>
            <div class="alert error"><?= h($errors['_global']) ?></div>
        <?php endif; ?>

        <form method="post" action="/login" class="card">
            <div class="form-group">
                <label>Email</label>
                <input name="email" value="<?= h($old['email'] ?? '') ?>" placeholder="student@example.com">
                <?php if (!empty($errors['email'])): ?>
                    <div class="error-text"><?= h($errors['email']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" placeholder="123456">
                <?php if (!empty($errors['password'])): ?>
                    <div class="error-text"><?= h($errors['password']) ?></div>
                <?php endif; ?>
            </div>

            <div class="form-group">
                <label>
                    <input type="checkbox" name="remember" value="1" style="width:auto;">
                    Remember me
                </label>
                <small>Lab04 chỉ giới thiệu rủi ro: không lưu password trong cookie.</small>
            </div>

            <button class="btn primary" type="submit">Login</button>
        </form>

        <p><a href="/">Quay lại trang chủ</a></p>
    </main>
</body>
</html>