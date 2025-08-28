<?php
require_once __DIR__.'/../app/includes/auth.php';
if (isAuthenticated()) { header('Location: /public/dashboard.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    if (login($username, $password)) {
        header('Location: /public/dashboard.php');
        exit;
    } else {
        $error = 'Nama pengguna atau kata sandi salah';
    }
}
$pageTitle = 'Masuk - Warung Makan Mama Zaini';
include __DIR__.'/../app/includes/header.php';
?>

<div class="login-wrap">
  <div class="card login-card">
    <div class="center">
      <div style="font-size:40px">🏪</div>
      <h2>Masuk</h2>
      <div class="muted">Warung Makan Mama Zaini</div>
    </div>
    <?php if ($error): ?>
      <div class="card" style="background:#1e293b;color:#fecaca;margin-top:12px">⚠ <?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    <form method="post" style="margin-top:12px">
      <label>Nama Pengguna</label>
      <input type="text" name="username" placeholder="Nama Pengguna" required>
      <label>Kata Sandi</label>
      <input type="password" name="password" placeholder="Kata Sandi" required>
      <div class="actions">
        <button class="btn" type="submit">Lanjutkan</button>
      </div>
    </form>
  </div>
  </div>

<?php include __DIR__.'/../app/includes/footer.php'; ?>

