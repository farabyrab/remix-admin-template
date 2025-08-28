<?php
require_once __DIR__.'/../app/includes/auth.php';
requireAuth();
$user = $_SESSION['user'];
$message = '';
if($_SERVER['REQUEST_METHOD']==='POST'){
  $name = trim($_POST['name']??'');
  $email = trim($_POST['email']??'');
  if($name && $email){
    $_SESSION['user']['name']=$name;
    $_SESSION['user']['email']=$email;
    if(!empty($_POST['old_pass']) && !empty($_POST['new_pass'])){
      // demo only; no real persistence
      $message = 'Profil dan kata sandi diperbarui';
    } else {
      $message = 'Profil diperbarui';
    }
  }
}
$pageTitle = 'Profil Saya';
include __DIR__.'/../app/includes/header.php';
?>

<div class="layout">
  <aside class="sidebar">
    <div class="brand">🏪 <span>Warung Makan Mm. Zaini</span></div>
    <nav>
      <a href="/public/dashboard.php">Beranda</a>
      <a href="/public/manage.php">Kelola</a>
      <a href="/public/reports.php">Laporan</a>
      <a class="active" href="#">Profil</a>
      <a href="/public/logout.php">Keluar</a>
    </nav>
  </aside>
  <main class="content">
    <div class="topbar">
      <button class="menu-btn" data-toggle-sidebar>=</button>
      <h2>Profil Saya</h2>
    </div>
    <div class="grid cols-2">
      <div class="card">
        <p class="muted">Kelola informasi profil Anda untuk mengontrol, melindungi dan mengamankan akun</p>
        <?php if($message): ?><div class="card" style="background:#0c1b2f;color:#bbf7d0">✅ <?php echo htmlspecialchars($message) ?></div><?php endif; ?>
        <form method="post">
          <label>Nama</label>
          <input type="text" name="name" value="<?php echo htmlspecialchars($_SESSION['user']['name']); ?>" required>
          <label>E-mail</label>
          <input type="email" name="email" value="<?php echo htmlspecialchars($_SESSION['user']['email']); ?>" required>
          <label>Ubah Kata Sandi Lama</label>
          <input type="password" name="old_pass" placeholder="Kata Sandi Lama">
          <label>Kata Sandi Baru</label>
          <input type="password" name="new_pass" placeholder="Kata Sandi Baru">
          <div class="actions">
            <button class="btn" type="submit">Simpan</button>
            <a class="btn ghost" href="/public/logout.php">Keluar</a>
          </div>
        </form>
      </div>
      <div class="card center">
        <div style="font-size:80px">👤</div>
        <div class="actions" style="justify-content:center">
          <button class="btn secondary" type="button">Pilih Gambar</button>
        </div>
        <div class="muted" style="margin-top:8px">Ukuran gambar: maks. 1 MB — JPEG/PNG</div>
      </div>
    </div>
  </main>
</div>

<?php include __DIR__.'/../app/includes/footer.php'; ?>

