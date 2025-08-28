<?php
require_once __DIR__.'/../app/includes/auth.php';
requireAuth();
require_once __DIR__.'/../app/includes/storage.php';
$menus = readJson('menus.json', []);
$pageTitle = 'Beranda - Ubah Menu';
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
      <input type="text" placeholder="Cari Menu" style="width:320px" oninput="filterMenu(this.value)">
    </div>
    <div class="grid cols-3" id="menu-grid">
      <?php foreach ($menus as $menu): ?>
        <a class="card menu-card" href="/public/edit.php?id=<?php echo urlencode($menu['id']); ?>">
          <img src="<?php echo htmlspecialchars($menu['image'] ?? '/public/assets/img/placeholder.png'); ?>" alt="menu">
          <div class="title"><?php echo htmlspecialchars($menu['name'] ?? 'Menu'); ?></div>
          <div class="price">Rp <?php echo number_format((int)($menu['price'] ?? 0),0,',','.'); ?></div>
          <div class="status"><?php echo !empty($menu['available']) ? 'Tersedia' : 'Tidak Tersedia'; ?></div>
        </a>
      <?php endforeach; ?>
    </div>
  </main>
</div>

<script>
function filterMenu(q){
  q = (q||'').toLowerCase();
  document.querySelectorAll('#menu-grid .menu-card').forEach(card=>{
    const name = card.querySelector('.title')?.textContent.toLowerCase()||'';
    card.style.display = name.includes(q) ? '' : 'none';
  })
}
</script>

<?php include __DIR__.'/../app/includes/footer.php'; ?>

