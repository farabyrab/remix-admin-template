<?php
require_once __DIR__.'/../app/includes/auth.php';
requireAuth();
require_once __DIR__.'/../app/includes/storage.php';
$menus = readJson('menus.json', []);
$id = $_GET['id'] ?? '';
$menu = null;
foreach ($menus as $m) { if ($m['id'] === $id) { $menu = $m; break; } }
if(!$menu){ header('Location: /public/dashboard.php'); exit; }

if($_SERVER['REQUEST_METHOD']==='POST'){
  foreach($menus as &$m){
    if($m['id']===$id){
      $m['name'] = trim($_POST['name']??$m['name']);
      $m['price'] = (int)($_POST['price']??$m['price']);
      $m['available'] = isset($_POST['available']);
      $m['desc'] = trim($_POST['desc']??$m['desc']);
    }
  }
  writeJson('menus.json',$menus);
  header('Location: /public/dashboard.php');
  exit;
}

$pageTitle = 'Edit Menu';
include __DIR__.'/../app/includes/header.php';
?>

<div class="layout">
  <aside class="sidebar">
    <div class="brand">🏪 <span>Warung Makan Mm. Zaini</span></div>
    <nav>
      <a class="active" href="/public/dashboard.php">Beranda</a>
      <a href="/public/manage.php">Kelola</a>
      <a href="/public/reports.php">Laporan</a>
      <a href="/public/profile.php">Profil</a>
      <a href="/public/logout.php">Keluar</a>
    </nav>
  </aside>
  <main class="content">
    <div class="topbar">
      <button class="menu-btn" data-toggle-sidebar>=</button>
      <h2>Edit Menu</h2>
    </div>
    <div class="grid cols-2">
      <div class="card center">
        <div class="chart" style="height:260px">Gambar</div>
        <div class="actions" style="justify-content:center"><button class="btn secondary">Pilih Gambar</button></div>
      </div>
      <div class="card">
        <form method="post">
          <label>Nama Menu</label>
          <input type="text" name="name" value="<?php echo htmlspecialchars($menu['name']); ?>" required>
          <label>Harga</label>
          <input type="number" name="price" value="<?php echo (int)$menu['price']; ?>" required>
          <label>Tersedia</label>
          <input type="text" value="<?php echo !empty($menu['available']) ? 'Ya' : 'Tidak'; ?>" disabled>
          <label>Status</label>
          <div class="actions">
            <label><input type="radio" name="available" value="1" <?php echo !empty($menu['available'])?'checked':''; ?>> Aktif</label>
            <label><input type="radio" name="available" value="" <?php echo empty($menu['available'])?'checked':''; ?>> Tidak Aktif</label>
          </div>
          <label>Deskripsi Menu</label>
          <textarea name="desc"><?php echo htmlspecialchars($menu['desc']??''); ?></textarea>
          <div class="actions">
            <a class="btn ghost" href="/public/dashboard.php">Kembali</a>
            <button class="btn secondary" type="submit" name="mode" value="edit">Ubah</button>
            <button class="btn" type="submit">Simpan</button>
            <a class="btn ghost" href="/public/dashboard.php">Batal</a>
          </div>
        </form>
      </div>
    </div>
  </main>
</div>

<?php include __DIR__.'/../app/includes/footer.php'; ?>

