<?php
require_once __DIR__.'/includes/auth.php';
require_login();
$title = 'Pemesanan';
$active = 'home';
$menus = json_decode(file_get_contents(__DIR__.'/data/menus.json'), true) ?: [];
$id = (int)($_GET['id'] ?? 0);
$menu = null;
foreach ($menus as $m) if ($m['id']===$id) $menu=$m;
if (!$menu) { header('Location:/home.php'); exit; }
include __DIR__.'/includes/header.php';
include __DIR__.'/includes/sidebar.php';
include __DIR__.'/includes/topbar.php';
?>
<section class="section order">
    <h2>Pemesanan</h2>
    <div class="order-grid">
        <div class="left">
            <div class="img xl ph">Gambar</div>
            <div class="desc">
                <h3>Deskripsi</h3>
                <p><?= htmlspecialchars($menu['desc'] ?: 'Tidak ada deskripsi.') ?></p>
            </div>
        </div>
        <div class="right">
            <div class="title"><?= htmlspecialchars($menu['name']) ?></div>
            <div class="price">Harga: Rp <?= number_format($menu['price'],0,',','.') ?></div>
            <div class="qty">
                <span>Kuantitas</span>
                <div class="qty-ctrl" data-target="#qty">
                    <button class="btn minus" type="button">-</button>
                    <input id="qty" type="number" min="1" max="<?= (int)$menu['stock'] ?>" value="1">
                    <button class="btn plus" type="button">+</button>
                </div>
                <div class="muted">Tersedia: <?= (int)$menu['stock'] ?></div>
            </div>
            <form method="post" action="/cart.php" class="v-gap">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="id" value="<?= (int)$menu['id'] ?>">
                <input type="hidden" name="qty" id="qtyField" value="1">
                <button class="btn btn-primary" type="submit">🛒 Masukkan Keranjang</button>
            </form>
            <div class="hr"></div>
            <div class="actions">
                <a class="btn" href="/home.php">Kembali</a>
                <a class="btn btn-secondary" href="/checkout.php">Lanjutkan</a>
            </div>
        </div>
    </div>
</section>
<script>
document.querySelectorAll('.qty-ctrl').forEach(ctrl=>{
    const input = document.querySelector(ctrl.dataset.target);
    ctrl.querySelector('.minus').onclick=()=>{ input.stepDown(); sync(); };
    ctrl.querySelector('.plus').onclick=()=>{ input.stepUp(); sync(); };
    input.oninput=sync;
    function sync(){ document.getElementById('qtyField').value = input.value; }
});
</script>
<?php include __DIR__.'/includes/footer.php'; ?>

