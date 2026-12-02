<?php
require '../../config/koneksi.php';
require '../../config/auth.php';
wajib_login('siswa');
$judul = 'Katalog Buku';
$kategori = mysqli_fetch_all(q($conn, "SELECT * FROM kategori ORDER BY nama_kategori"), MYSQLI_ASSOC);
include '../header.php';
?>
<div class="cari-form">
  <input type="text" id="cari" placeholder="Ketik judul atau penulis..." autofocus>
  <select id="kategori">
    <option value="0">Semua kategori</option>
    <?php foreach ($kategori as $k): ?><option value="<?= $k['id'] ?>"><?= e($k['nama_kategori']) ?></option><?php endforeach; ?>
  </select>
</div>
<div class="tabel-wrap">
<table>
  <thead><tr><th>No</th><th>Judul</th><th>Penulis</th><th>Kategori</th><th>Rak</th><th>Stok</th><th>Status</th></tr></thead>
  <tbody id="hasil"></tbody>
</table>
</div>
<script>var URL_CARI = '<?= BASE ?>/actions/cari.php';</script>
<?php include '../footer.php'; ?>
