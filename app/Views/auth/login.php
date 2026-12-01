<?php
// app/Views/auth/login.php
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
$old = $_SESSION['old'] ?? [];
unset($_SESSION['old']);
?>
<!DOCTYPE html>
<html>
<head><title>Login - SIKAP</title></head>
<body>
    <h1>Login SIKAP</h1>

    <?php if ($flash): ?>
        <p style="color: <?= $flash['type'] === 'error' ? 'red' : 'green' ?>">
            <?= htmlspecialchars($flash['message']) ?>
        </p>
    <?php endif; ?>

    <form method="POST" action="/auth/login">
        <?= \App\Core\Csrf::field() ?>
        <label>Username: <input type="text" name="username" value="<?= htmlspecialchars($old['username'] ?? '') ?>"></label><br>
        <label>Password: <input type="password" name="password"></label><br>
        <button type="submit">Login</button>
    </form>
</body>
</html>