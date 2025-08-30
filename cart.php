<?php
require_once __DIR__.'/includes/auth.php';
require_login();
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

$menus = json_decode(file_get_contents(__DIR__.'/data/menus.json'), true) ?: [];
$byId = [];
foreach ($menus as $m) $byId[$m['id']] = $m;

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $action = $_POST['action'] ?? '';
    if ($action==='add') {
        $id = (int)$_POST['id']; $qty = max(1,(int)$_POST['qty']);
        $found = false;
        foreach ($_SESSION['cart'] as &$ci) {
            if ($ci['id']===$id) { $ci['qty'] += $qty; $found=true; break; }
        }
        unset($ci);
        if (!$found) $_SESSION['cart'][] = ['id'=>$id,'qty'=>$qty];
        header('Location:/cart.php'); exit;
    }
    if ($action==='update') {
        $id = (int)$_POST['id']; $qty = max(0,(int)$_POST['qty']);
        foreach ($_SESSION['cart'] as $k=>&$ci) {
            if ($ci['id']===$id) { if ($qty===0) unset($_SESSION['cart'][$k]); else $ci['qty']=$qty; break; }
        }
        unset($ci);
        header('Location:/cart.php'); exit;
    }
    if ($action==='remove') {
        $id = (int)$_POST['id'];
        foreach ($_SESSION['cart'] as $k=>$ci) if ($ci['id']===$id) unset($_SESSION['cart'][$k]);
        header('Location:/cart.php'); exit;
    }
}

$title='Keranjang';
$active='home';
include __DIR__.'/includes/header.php';
include __DIR__.'/includes/sidebar.php';
include __DIR__.'/includes/topbar.php';

$cart = array_values($_SESSION['cart'] ?? []);
function subtotal($ci,$byId){ $m=$byId[$ci['id']]??['price'=>0]; return $ci['qty']*($m['price']??0); }
$total = array_sum(array_map(fn($ci)=>subtotal($ci,$byId), $cart));
?>
<section class="section">
    <a class="btn" href="/home.php">Kembali</a>
    <h2>Detail Keranjang Pemesanan</h2>
    <form method="post" id="bulkForm">
    <div class="cart-list">
        <?php foreach ($cart as $ci): $m=$byId[$ci['id']]??null; if(!$m) continue; ?>
            <div class="cart-row">
                <input type="checkbox" class="chk" checked>
                <div class="img sm ph">Gambar</div>
                <div class="grow">
                    <div class="title"><?= htmlspecialchars($m['name']) ?></div>
                    <div class="muted">total harga: Rp <?= number_format(subtotal($ci,$byId),0,',','.') ?></div>
                </div>
                <form method="post" action="/cart.php" class="inline">
                    <input type="hidden" name="action" value="update">
                    <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                    <div class="qty-ctrl">
                        <button class="btn" onclick="this.nextElementSibling.stepDown()" type="button">-</button>
                        <input class="qty-input" type="number" name="qty" min="0" value="<?= (int)$ci['qty'] ?>">
                        <button class="btn" onclick="this.previousElementSibling.stepUp()" type="button">+</button>
                    </div>
                    <button class="btn btn-secondary" type="submit">Simpan</button>
                </form>
                <form method="post" action="/cart.php" class="inline">
                    <input type="hidden" name="action" value="remove">
                    <input type="hidden" name="id" value="<?= (int)$m['id'] ?>">
                    <button class="btn danger" type="submit">Hapus</button>
                </form>
            </div>
        <?php endforeach; ?>
    </div>
    </form>
    <div class="cart-footer">
        <label><input id="selectAll" type="checkbox" checked> Pilih Semua</label>
        <div class="spacer"></div>
        <div>Total (<?= count($cart) ?> Pesanan) : Rp <?= number_format($total,0,',','.') ?></div>
        <a class="btn btn-primary" href="/checkout.php">CekOut</a>
    </div>
</section>
<script>
document.getElementById('selectAll').addEventListener('change', e=>{
    document.querySelectorAll('.chk').forEach(c=>c.checked=e.target.checked);
});
</script>
<?php include __DIR__.'/includes/footer.php'; ?>

