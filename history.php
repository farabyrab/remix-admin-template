<?php
require_once __DIR__.'/includes/auth.php';
require_login();
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

$menus = json_decode(file_get_contents(__DIR__.'/data/menus.json'), true) ?: [];
$byId=[]; foreach($menus as $m) $byId[$m['id']]=$m;

if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (($_POST['action'] ?? '')==='cancel') {
        $id=(int)$_POST['id'];
        foreach ($_SESSION['orders'] as &$o) {
            if ($o['id']===$id) { $o['status']='dibatalkan'; break; }
        }
        unset($o);
    }
    header('Location:/history.php'); exit;
}

$orders = $_SESSION['orders'] ?? [];

$title='Riwayat Pemesanan';
$active='home';
include __DIR__.'/includes/header.php';
include __DIR__.'/includes/sidebar.php';
include __DIR__.'/includes/topbar.php';
?>
<section class="section">
    <a class="btn" href="/home.php">Kembali</a>
    <h2>Riwayat Pemesanan</h2>
    <div class="table">
        <div class="thead">
            <div>Hari/Tanggal</div><div>No Antrian</div><div>Nama Menu</div><div>Jumlah</div><div>Gambar</div><div>Status</div><div>Total Harga</div>
        </div>
        <?php foreach ($orders as $o): 
            $first = $o['items'][0] ?? null;
            $name = $first && isset($byId[$first['id']]) ? $byId[$first['id']]['name'] : '-';
            $qtyTotal = array_sum(array_column($o['items'],'qty'));
        ?>
        <div class="trow">
            <div><?= htmlspecialchars($o['datetime']) ?></div>
            <div>#<?= (int)$o['id'] ?></div>
            <div><?= htmlspecialchars($name) ?> (+<?= max(0,$qtyTotal-1) ?>)</div>
            <div><?= (int)$qtyTotal ?></div>
            <div class="img xs ph">Gambar</div>
            <div><?= htmlspecialchars($o['status']) ?></div>
            <div>Rp <?= number_format($o['total'],0,',','.') ?></div>
        </div>
        <div class="row-actions">
            <a class="btn" href="/home.php">Beli Lagi</a>
            <?php if ($o['status']!=='dibatalkan'): ?>
                <form method="post" onsubmit="return confirm('Ingin membatalkan pesanan?');" class="inline">
                    <input type="hidden" name="action" value="cancel">
                    <input type="hidden" name="id" value="<?= (int)$o['id'] ?>">
                    <button class="btn danger">Batal Pesanan</button>
                </form>
            <?php endif; ?>
        </div>
        <?php endforeach; ?>
    </div>
</section>
<?php include __DIR__.'/includes/footer.php'; ?>

