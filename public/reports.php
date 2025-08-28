<?php
require_once __DIR__.'/../app/includes/auth.php';
requireAuth();
require_once __DIR__.'/../app/includes/storage.php';
$orders = readJson('orders.json', []);
$pageTitle = 'Laporan';
include __DIR__.'/../app/includes/header.php';
?>

<div class="layout">
  <aside class="sidebar">
    <div class="brand">🏪 <span>Warung Makan Mm. Zaini</span></div>
    <nav>
      <a href="/public/dashboard.php">Beranda</a>
      <a href="/public/manage.php">Kelola</a>
      <a class="active" href="#">Laporan</a>
      <a href="/public/profile.php">Profil</a>
      <a href="/public/logout.php">Keluar</a>
    </nav>
  </aside>
  <main class="content">
    <div class="topbar">
      <button class="menu-btn" data-toggle-sidebar>=</button>
      <h2>Laporan</h2>
    </div>

    <div class="card">
      <div class="actions">
        <button class="btn">Tambahkan File</button>
        <button class="btn ghost">Cadangkan</button>
        <button class="btn ghost">Pulihkan</button>
      </div>
      <div style="overflow:auto;margin-top:10px">
        <table id="orders-table">
          <thead>
            <tr>
              <th>hari/tanggal pembelian</th>
              <th>no antrian</th>
              <th>nama menu</th>
              <th>gambar</th>
              <th>jumlah</th>
              <th>status</th>
              <th>nama pelanggan</th>
              <th>total harga</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach($orders as $o): ?>
            <tr contenteditable>
              <td><?php echo htmlspecialchars($o['date']??''); ?></td>
              <td><?php echo htmlspecialchars($o['queue']??''); ?></td>
              <td><?php echo htmlspecialchars($o['menu']??''); ?></td>
              <td><?php echo htmlspecialchars($o['image']??''); ?></td>
              <td><?php echo (int)($o['qty']??0); ?></td>
              <td><?php echo htmlspecialchars($o['status']??''); ?></td>
              <td><?php echo htmlspecialchars($o['customer']??''); ?></td>
              <td><?php echo (int)($o['total']??0); ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
        <div class="actions">
          <button class="btn">Tambah</button>
          <button class="btn secondary">Ubah</button>
          <button class="btn ghost">Hapus Semua</button>
        </div>
      </div>
    </div>

    <div class="grid cols-2" style="margin-top:16px">
      <div class="card">
        <h3>Grafik</h3>
        <div id="chart" class="chart">Diagram akan diperbarui otomatis</div>
      </div>
      <div class="card">
        <h3>Menu Terlaris</h3>
        <table id="bestseller-table">
          <thead>
            <tr><th>No</th><th>Menu Makanan</th><th>Harga</th><th>Jumlah</th><th>Total Pendapatan</th></tr>
          </thead>
          <tbody>
            <tr contenteditable><td>1</td><td></td><td></td><td></td><td></td></tr>
            <tr contenteditable><td>2</td><td></td><td></td><td></td><td></td></tr>
            <tr contenteditable><td>3</td><td></td><td></td><td></td><td></td></tr>
          </tbody>
        </table>
        <div class="actions">
          <button class="btn">Unggah</button>
          <button class="btn secondary">Ubah</button>
          <button class="btn ghost">Hapus</button>
        </div>
      </div>
    </div>

    <div class="card" style="margin-top:16px">
      <h3>Kusioner</h3>
      <div class="actions">
        <button class="btn">Tambahkan File</button>
        <button class="btn ghost">Tambah</button>
        <button class="btn ghost">Hapus</button>
      </div>
      <div class="grid cols-2" style="margin-top:10px">
        <div class="card">
          <b>Formulir UAT Kepuasan Pelanggan</b>
          <div class="grid cols-2">
            <div><label>Nama</label><input type="text"></div>
            <div><label>Tanggal</label><input type="text" placeholder="/ / "></div>
          </div>
          <p class="muted">Instruksi: Jawab pertanyaan berikut berdasarkan pengalaman menggunakan website ini. Nilai 1-5.</p>
          <ol>
            <li>Apakah aplikasi membantu admin mengelola data menu dan harga?</li>
            <li>Apakah website membantu admin dalam mengelola data menu makanan dan harga?</li>
          </ol>
        </div>
        <div class="card">
          <b>Hasil Kuisioner Pelanggan</b>
          <div class="chart" id="chart-pie">Diagram persentase jawaban kuisioner</div>
          <table id="q-table" style="margin-top:10px">
            <thead>
              <tr><th>No</th><th>Pertanyaan</th><th>SS</th><th>S</th><th>N</th><th>TS</th><th>STS</th><th>Skor</th><th>Persentase</th></tr>
            </thead>
            <tbody>
              <tr contenteditable><td>1</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
              <tr contenteditable><td>2</td><td></td><td></td><td></td><td></td><td></td><td></td><td></td><td></td></tr>
            </tbody>
          </table>
          <div class="actions">
            <button class="btn">Unggah</button>
            <button class="btn secondary">Ubah</button>
            <button class="btn ghost">Hapus</button>
          </div>
        </div>
      </div>
    </div>
  </main>
</div>

<?php include __DIR__.'/../app/includes/footer.php'; ?>

