<?php
require_once __DIR__.'/includes/auth.php';
require_login();
$title = 'Beranda - Menu';
$active = 'home';
$menus = json_decode(file_get_contents(__DIR__.'/data/menus.json'), true) ?: [];
$q = strtolower(trim($_GET['q'] ?? ''));
if ($q !== '') {
    $menus = array_values(array_filter($menus, fn($m)=>str_contains(strtolower($m['name']), $q)));
}
include __DIR__.'/includes/header.php';
include __DIR__.'/includes/sidebar.php';
include __DIR__.'/includes/topbar.php';
?>
<section class="section">
    <h2>Menu</h2>
    <div class="cards">
    <?php foreach ($menus as $m): ?>
        <div class="card">
            <div class="img ph">Gambar</div>
            <div class="card-body">
                <div class="title"><?= htmlspecialchars($m['name']) ?></div>
                <div class="meta">Rp <?= number_format($m['price'],0,',','.') ?></div>
                <div class="meta">Tersedia: <?= (int)$m['stock'] ?></div>
                <div class="actions">
                    <a class="btn btn-primary" href="/order.php?id=<?= (int)$m['id'] ?>">Beli</a>
                    <form method="post" action="/cart.php" class="inline">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                        <input type="hidden" name="qty" value="1">
                        <button class="btn">🛒</button>
                    </form>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
    </div>
</section>
<section class="section">
    <h3>Menu Tersedia</h3>
    <div class="cards sm">
        <?php foreach ($menus as $m): ?>
            <a class="card link" href="/order.php?id=<?= (int)$m['id'] ?>">
                <div class="img ph">Gambar</div>
                <div class="card-body">
                    <div class="title"><?= htmlspecialchars($m['name']) ?></div>
                    <div class="meta">Rp <?= number_format($m['price'],0,',','.') ?></div>
                </div>
            </a>
        <?php endforeach; ?>
    </div>
  </section>
<?php include __DIR__.'/includes/footer.php'; ?>

