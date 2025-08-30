<?php
$cartCount = isset($_SESSION['cart']) ? array_sum(array_column($_SESSION['cart'],'qty')) : 0;
?>
<header class="topbar">
    <button id="menuToggle" class="icon-btn" aria-label="Menu">≡</button>
    <a class="wa-btn" href="https://wa.me/6281234567890" target="_blank" rel="noopener">WhatsApp Kami</a>
    <div class="right">
        <a class="icon-btn" href="/cart.php" title="Keranjang">🛒<span class="badge"><?= $cartCount ?></span></a>
        <a class="icon-btn" href="/history.php" title="Riwayat">🔁</a>
        <button class="icon-btn" title="Notifikasi" onclick="alert('Tidak ada notifikasi')">🔔</button>
        <form action="/home.php" method="get" class="search">
            <input type="text" name="q" placeholder="Cari Menu" value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
            <button type="submit" class="icon-btn">🔍</button>
        </form>
    </div>
    </header>
<main class="content">

