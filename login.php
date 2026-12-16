<?php
declare(strict_types=1);
session_start();
require __DIR__ . '/config/database.php';

if (!empty($_SESSION['user'])) {
    header('Location: pages/dashboard.php');
    exit;
}

if (empty($_SESSION['login_token'])) {
    $_SESSION['login_token'] = bin2hex(random_bytes(32));
}
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!hash_equals($_SESSION['login_token'], (string) ($_POST['login_token'] ?? ''))) {
        http_response_code(419);
        exit('Permintaan tidak valid. Muat ulang halaman login dan coba lagi.');
    }
    $login = trim((string) ($_POST['login'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $statement = $pdo->prepare('SELECT id_user, nama, email, password, role FROM users WHERE email = ? OR LOWER(nama) = LOWER(?) LIMIT 1');
    $statement->execute([$login, $login]);
    $user = $statement->fetch();
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        unset($_SESSION['login_token']);
        unset($user['password']);
        $_SESSION['user'] = $user;
        header('Location: pages/dashboard.php');
        exit;
    }
    $error = 'Email atau password tidak sesuai.';
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Restoran Nusantara</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/css/style.css" rel="stylesheet">
</head>
<body class="login-page">
<div class="card login-card">
    <div class="card-body p-4">
        <h2 class="h4 text-center text-primary mb-1">RESTORAN NUSANTARA</h2>
        <p class="text-center text-muted mb-4">Silakan masuk ke sistem</p>
        <?php if ($error !== ''): ?><div class="alert alert-danger"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></div><?php endif; ?>
        <form method="post">
            <input type="hidden" name="login_token" value="<?= htmlspecialchars($_SESSION['login_token'], ENT_QUOTES, 'UTF-8') ?>">
            <div class="mb-3">
                <label class="form-label" for="login">Username atau Email</label>
                <input class="form-control" id="login" name="login" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Password</label>
                <input class="form-control" id="password" type="password" name="password" required>
            </div>
            <button class="btn btn-primary w-100" type="submit">Masuk</button>
        </form>
        <p class="small text-muted mt-3 mb-0">Akun awal: admin@restoran.test</p>
    </div>
</div>
</body>
</html>
