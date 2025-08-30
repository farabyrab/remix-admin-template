<?php
require_once __DIR__.'/includes/auth.php';
require_login();
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

$menus = json_decode(file_get_contents(__DIR__.'/data/menus.json'), true) ?: [];
$byId = [];
foreach ($menus as $m) $byId[$m['id']]=$m;

$cart = array_values($_SESSION['cart'] ?? []);
$rows = [];
$total=0;
foreach ($cart as $ci) {
    $m=$byId[$ci['id']]??null; if(!$m) continue;
    $sub=$ci['qty']*$m['price']; $total+=$sub;
    $rows[]=['m'=>$m,'qty'=>$ci['qty'],'sub'=>$sub];
}

if ($_SERVER['REQUEST_METHOD']==='POST') {
    $method = $_POST['payment'] ?? 'tunai';
    $note = trim($_POST['note'] ?? '');
    $order = [
        'id'=> time(),
        'items'=>$cart,
        'total'=>$total,
        'payment'=>$method,
        'note'=>$note,
        'status'=>'diproses',
        'datetime'=>date('Y-m-d H:i:s')
    ];
    $_SESSION['orders'] = array_merge([$order], $_SESSION['orders'] ?? []);
    $_SESSION['cart'] = [];
    header('Location:/history.php');
    exit;
}

$title='CekOut';
$active='home';
include __DIR__.'/includes/header.php';
include __DIR__.'/includes/sidebar.php';
include __DIR__.'/includes/topbar.php';
?>
<section class="section">
    <h2>CekOut</h2>
    <div class="table">
        <div class="thead">
            <div>Menu Pesanan</div><div>Harga Satuan</div><div>Jumlah</div><div>Subtotal Pesanan</div>
        </div>
        <?php foreach ($rows as $r): ?>
            <div class="trow">
                <div class="cell">
                    <div class="img xs ph">Gambar</div>
                    <?= htmlspecialchars($r['m']['name']) ?>
                </div>
                <div>Rp <?= number_format($r['m']['price'],0,',','.') ?></div>
                <div><?= (int)$r['qty'] ?></div>
                <div>Rp <?= number_format($r['sub'],0,',','.') ?></div>
            </div>
        <?php endforeach; ?>
    </div>
    <form method="post" class="v-gap">
        <details open class="box">
            <summary>Pilih Metode Pembayaran</summary>
            <label><input type="radio" name="payment" value="tunai" checked> Tunai</label>
            <label><input type="radio" name="payment" value="transfer"> Transfer</label>
        </details>
        <label>Pesan:
            <input type="text" name="note" placeholder="(Opsional) Tinggalkan Pesan">
        </label>
        <div class="checkout-bar">
            <a class="btn" href="/cart.php">Kembali</a>
            <div>
                <div class="muted">Total Pembayaran</div>
                <div class="total">Rp <?= number_format($total,0,',','.') ?></div>
            </div>
            <button class="btn btn-primary" type="submit">Buat Pesanan 🧾</button>
        </div>
    </form>
</section>
<?php include __DIR__.'/includes/footer.php'; ?>

