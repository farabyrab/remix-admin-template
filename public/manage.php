<?php
require_once __DIR__.'/../app/includes/auth.php';
requireAuth();
require_once __DIR__.'/../app/includes/storage.php';
$menus = readJson('menus.json', []);

// Handle create
if($_SERVER['REQUEST_METHOD']==='POST' && ($_POST['action']??'')==='add'){
  $id = uniqid('m_', true);
  $menus[] = [
    'id'=>$id,
    'name'=>trim($_POST['name']??''),
    'price'=>(int)($_POST['price']??0),
    'stock'=>(int)($_POST['stock']??0),
    'image'=>'/public/assets/img/placeholder.png',
    'desc'=>trim($_POST['desc']??''),
    'available'=>true
  ];
  writeJson('menus.json',$menus);
  header('Location: /public/manage.php');
  exit;
}

// Handle delete
if(isset($_GET['delete'])){
  $menus = array_values(array_filter($menus, fn($m)=>$m['id'] !== $_GET['delete']));
  writeJson('menus.json',$menus);
  header('Location: /public/manage.php');
  exit;
}

$pageTitle = 'Kelola Menu';
include __DIR__.'/../app/includes/header.php';
?>

<div class="layout">
  <aside class="sidebar">
    <div class="brand">🏪 <span>Warung Makan Mm. Zaini</span></div>
    <nav>
      <a href="/public/dashboard.php">Beranda</a>
      <a class="active" href="#">Kelola</a>
      <a href="/public/reports.php">Laporan</a>
      <a href="/public/profile.php">Profil</a>
      <a href="/public/logout.php">Keluar</a>
    </nav>
  </aside>
  <main class="content">
    <div class="topbar">
      <button class="menu-btn" data-toggle-sidebar>=</button>
      <h2>Kelola</h2>
    </div>

    <div class="card">
      <h3>Data Makanan Dan Harga</h3>
      <form method="post">
        <input type="hidden" name="action" value="add">
        <div class="grid cols-2">
          <div>
            <label>Nama *</label>
            <input type="text" name="name" required>
          </div>
          <div>
            <label>Harga *</label>
            <input type="number" name="price" required>
          </div>
          <div>
            <label>Stok *</label>
            <input type="number" name="stock" required>
          </div>
          <div>
            <label>Gambar *</label>
            <input type="file" disabled>
          </div>
          <div style="grid-column:1/-1">
            <label>Deskripsi *</label>
            <textarea name="desc" required></textarea>
          </div>
        </div>
        <div class="actions">
          <button class="btn" type="submit">Tambah</button>
        </div>
      </form>
    </div>

    <div class="card" style="margin-top:16px">
      <h3>Penjadwalan Menu Otomatis</h3>
      <div class="grid cols-3">
        <?php foreach($menus as $m): ?>
        <div class="menu-card card">
          <img src="<?php echo htmlspecialchars($m['image']); ?>" alt="img">
          <div class="title"><?php echo htmlspecialchars($m['name']); ?></div>
          <div class="price">Rp <?php echo number_format((int)$m['price'],0,',','.'); ?></div>
          <div class="actions">
            <a class="btn ghost" href="/public/edit.php?id=<?php echo urlencode($m['id']); ?>">Ubah</a>
            <a class="btn secondary" href="?delete=<?php echo urlencode($m['id']); ?>" onclick="return confirm('Hapus menu?')">Hapus</a>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <div class="actions">
        <button class="btn">Simpan</button>
        <button class="btn ghost">Batal</button>
      </div>
    </div>

    <div class="card" style="margin-top:16px">
      <h3>Kelola Metode Pembayaran</h3>
      <div class="grid cols-3">
        <div class="card">
          <b>Transfer Bank</b>
          <label><input type="checkbox" checked> Aktifkan</label>
        </div>
        <div class="card">
          <b>E-Wallet</b>
          <label><input type="checkbox" checked> Aktifkan</label>
        </div>
        <div class="card">
          <b>Bayar di Tempat</b>
          <label><input type="checkbox" checked> Aktifkan</label>
        </div>
      </div>
    </div>
  </main>
</div>

<?php include __DIR__.'/../app/includes/footer.php'; ?>

