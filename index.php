<?php
require_once __DIR__.'/includes/auth.php';
session_start();

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if ($username !== '' && $password !== '') {
        $_SESSION['user'] = [
            'username' => $username,
            'name' => $username,
            'phone' => '',
            'avatar' => '',
        ];
        $_SESSION['cart'] = $_SESSION['cart'] ?? [];
        $_SESSION['orders'] = $_SESSION['orders'] ?? [];
        header('Location: /home.php');
        exit;
    } else {
        $error = 'Nama pengguna dan kata sandi wajib diisi.';
    }
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Masuk - Warung Makan Mama Zaini</title>
    <link rel="stylesheet" href="/assets/css/style.css">
</head>
<body class="auth-page">
    <div class="auth-card">
        <div class="logo">🏪</div>
        <h2>Daftar Untuk Masuk</h2>
        <h3>Warung Makan Mama Zaini</h3>

        <?php if ($error): ?>
            <div class="alert alert-error"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>

        <form method="post" class="form">
            <label>Nama Pengguna
                <input type="text" name="username" placeholder="Nama Pengguna" required>
            </label>
            <label>Kata Sandi
                <input type="password" name="password" placeholder="Kata Sandi" required>
            </label>
            <button class="btn btn-primary w-100" type="submit">Lanjutkan</button>
        </form>

        <div class="muted s-gap">Tidak punya akun? Daftar Untuk Masuk</div>
        <button class="btn btn-outline w-100" type="button" onclick="alert('Integrasi Google placeholder')">Lanjutkan dengan Google</button>
    </div>
</body>
</html>

