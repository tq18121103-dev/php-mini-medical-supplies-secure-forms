<?php
$title = $title ?? 'Create Medical Supply';
$errors = $errors ?? [];
$old = $old ?? [];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($title) ?></title>
    <link rel="stylesheet" href="/assets/style.css">
</head>
<body>

<header class="topbar">
    <strong>PHP Mini Medical Supplies Router</strong>

    <nav>
        <a href="/">Home</a>
        <a href="/supplies">Supplies</a>
        <a href="/supplies/create">Create Supply</a>
        <a href="/health">Health</a>
        <a href="/login">Login</a>
    </nav>
</header>

<main class="container">

    <h1>Create Medical Supply</h1>
    <p>This form submits to <code>POST /supplies</code>.</p>

    <form class="form-card" method="POST" action="/supplies">
        <div class="form-group">
            <label>Supply name</label>
            <input
                type="text"
                name="name"
                value="<?= h($old['name'] ?? '') ?>"
                placeholder="Medical Mask"
            >

            <?php if (!empty($errors['name'])): ?>
                <small class="error-text">
                    <?= h($errors['name']) ?>
                </small>
            <?php endif; ?>
        </div>


        <div class="form-group">
            <label>Group</label>
            
            <select name="group">
                <option value="">Choose group</option>
                <option value="Protection" <?= (($old['group'] ?? '') === 'Protection') ? 'selected' : '' ?>>Protection</option>
                <option value="Diagnostic" <?= (($old['group'] ?? '') === 'Diagnostic') ? 'selected' : '' ?>>Diagnostic</option>
                <option value="Treatment" <?= (($old['group'] ?? '') === 'Treatment') ? 'selected' : '' ?>>Treatment</option>
                <option value="Emergency" <?= (($old['group'] ?? '') === 'Emergency') ? 'selected' : '' ?>>Emergency</option>
            </select>

            <?php if (!empty($errors['group'])): ?>
                <small class="error-text">
                    <?= h($errors['group']) ?>
                </small>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Supplier</label>
            <input
                type="text"
                name="supplier"
                value="<?= h($old['supplier'] ?? '') ?>"
                placeholder="VTCA Medical"
            >
            <?php if (!empty($errors['supplier'])): ?>
                <small class="error-text">
                    <?= h($errors['supplier']) ?>
                </small>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Supplier Email</label>
            <input
                type="text"
                name="supplier_email"
                value="<?= h($old['supplier_email'] ?? '') ?>"
                placeholder="supplier@example.com"
            >
            
            <?php if (!empty($errors['supplier_email'])): ?>
                <small class="error-text">
                    <?= h($errors['supplier_email']) ?>
                </small>
            <?php endif; ?>
        </div>
        <div class="form-group">
            <label>Supplier Phone</label>
            <input
                type="text"
                name="supplier_phone"
                value="<?= h($old['supplier_phone'] ?? '') ?>"
                placeholder="0901234567"
            >
            <?php if (!empty($errors['supplier_phone'])): ?>
                <small class="error-text">
                    <?= h($errors['supplier_phone']) ?>
                </small>
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Price</label>
            <input
                type="number"
                name="price"
                value="<?= h($old['price'] ?? '') ?>"
                placeholder="50000"
            >
            <?php if (!empty($errors['price'])): ?>
                <small class="error-text">
                    <?= h($errors['price']) ?>
                </small>
                
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Quantity</label>
            <input
                type="number"
                name="quantity"
                value="<?= h($old['quantity'] ?? '') ?>"
                placeholder="120"
            >
            <?php if (!empty($errors['quantity'])): ?>
                <small class="error-text">
                    <?= h($errors['quantity']) ?>
                </small>
            <?php endif; ?>
        </div>

        <div style="display:none;">
            <label>Website</label>
            <input type="text" name="website">
        </div>

        <button class="button" type="submit">Save Supply</button>
        <a class="button secondary" href="/supplies">Back to Supplies</a>
    </form>

</main>

</body>
</html>