<?php
require_once __DIR__.'/includes/auth.php';
require_login();
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

$user = $_SESSION['user'];

$msg = '';
if ($_SERVER['REQUEST_METHOD']==='POST') {
    if (isset($_POST['save_profile'])) {
        $user['name'] = trim($_POST['name'] ?? $user['name']);
        $user['phone'] = trim($_POST['phone'] ?? $user['phone']);
        if (!empty($_FILES['avatar']['name'])) {
            if ($_FILES['avatar']['size'] <= 1024*1024) {
                $ext = strtolower(pathinfo($_FILES['avatar']['name'], PATHINFO_EXTENSION));
                if (in_array($ext,['jpg','jpeg','png'])) {
                    $dest = '/assets/img/uploads/'.uniqid('ava_').'.'.$ext;
                    @move_uploaded_file($_FILES['avatar']['tmp_name'], __DIR__.$dest);
                    $user['avatar'] = $dest;
                } else { $msg='Format gambar harus JPEG/PNG.'; }
            } else { $msg='Ukuran gambar maks. 1MB.'; }
        }
        $_SESSION['user']=$user;
        $msg = $msg ?: 'Profil disimpan.';
    }
    if (isset($_POST['change_pass'])) {
        $msg = 'Kata sandi diperbarui (simulasi).';
    }
}

$title='Profil Saya';
$active='profile';
include __DIR__.'/includes/header.php';
include __DIR__.'/includes/sidebar.php';
include __DIR__.'/includes/topbar.php';
?>
<section class="section profile">
    <h2>Profil Saya</h2>
    <p class="muted">Kelola informasi profil Anda untuk mengontrol, melindungi dan mengamankan akun</p>
    <div class="profile-grid">
        <form method="post" enctype="multipart/form-data" class="box v-gap">
            <label>Nama Pengguna
                <input type="text" value="<?= htmlspecialchars($user['username']) ?>" disabled>
            </label>
            <label>Nama
                <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>">
            </label>
            <label>Nomor Telepon
                <input type="text" name="phone" value="<?= htmlspecialchars($user['phone']) ?>">
            </label>
            <div class="row">
                <button class="btn btn-primary" type="submit" name="save_profile">Simpan</button>
                <a class="btn danger" href="/logout.php">Keluar</a>
            </div>
        </form>
        <div class="box v-gap">
            <div class="avatar">
                <?php if ($user['avatar']): ?>
                    <img src="<?= htmlspecialchars($user['avatar']) ?>" alt="Avatar">
                <?php else: ?>
                    <div class="img lg ph">👤</div>
                <?php endif; ?>
            </div>
            <form method="post" enctype="multipart/form-data" class="v-gap">
                <label>Pilih Gambar
                    <input type="file" name="avatar">
                </label>
                <button class="btn" type="submit" name="save_profile">Unggah & Simpan</button>
            </form>
            <div class="muted">Ukuran gambar: maks. 1 MB • Format: JPEG, PNG</div>
            <form method="post" class="v-gap">
                <label>Kata Sandi Lama
                    <input type="password" name="old">
                </label>
                <label>Kata Sandi Baru
                    <input type="password" name="new">
                </label>
                <button class="btn btn-secondary" name="change_pass">Ubah Kata Sandi</button>
            </form>
            <?php if ($msg): ?><div class="alert"><?= htmlspecialchars($msg) ?></div><?php endif; ?>
        </div>
    </div>
  </section>
<?php include __DIR__.'/includes/footer.php'; ?>

