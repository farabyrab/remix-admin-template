<?php
$active = $active ?? '';
$user = $_SESSION['user'] ?? null;
?>
<aside id="sidebar" class="sidebar">
    <div class="brand">
        <span class="icon">🏪</span>
        <span class="name">Warung Mkn. Zaini</span>
    </div>
    <nav>
        <a href="/profile.php" class="<?= $active==='profile'?'active':'' ?>">👤 Pelanggan</a>
        <a href="/home.php" class="<?= $active==='home'?'active':'' ?>">🏠 Beranda</a>
    </nav>
    <div class="sidebar-footer">
        <?php if ($user): ?>
            <div class="user-chip">
                <span><?= htmlspecialchars($user['name'] ?? $user['username']) ?></span>
            </div>
        <?php endif; ?>
    </div>
</aside>

