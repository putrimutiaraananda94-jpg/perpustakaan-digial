<?php
require '../../config/koneksi.php';
require '../../config/auth.php';
wajib_login('admin');
$judul = 'Dashboard';

$jml_buku = mysqli_fetch_assoc(q($conn, "SELECT COUNT(*) n, COALESCE(SUM(stok),0) s FROM buku"));
$jml_agt = mysqli_fetch_assoc(q($conn, "SELECT COUNT(*) n FROM users WHERE role='siswa'"));
$dipinjam = mysqli_fetch_assoc(q($conn, "SELECT COUNT(*) n FROM peminjaman WHERE status='dipinjam'"));
$telat = mysqli_fetch_assoc(q($conn, "SELECT COUNT(*) n FROM peminjaman WHERE status='dipinjam' AND tgl_jatuh_tempo < CURDATE()"));
$terbaru = q($conn, "SELECT p.*, u.nama, b.judul FROM peminjaman p
    INNER JOIN users u ON p.user_id = u.id INNER JOIN buku b ON p.buku_id = b.id
    ORDER BY p.id DESC LIMIT 5");
include '../header.php';
?>
<div class="kotak-info">
  <div class="info"><b><?= $jml_buku['n'] ?></b>Judul Buku<small>(<?= $jml_buku['s'] ?> eksemplar tersedia)</small></div>
  <div class="info"><b><?= $jml_agt['n'] ?></b>Anggota</div>
  <div class="info"><b><?= $dipinjam['n'] ?></b>Sedang Dipinjam</div>
  <div class="info merah"><b><?= $telat['n'] ?></b>Terlambat</div>
</div>
<h3>5 Transaksi Terakhir</h3>
<div class="tabel-wrap">
<table>
  <tr><th>No</th><th>Peminjam</th><th>Judul Buku</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Status</th></tr>
  <?php $no = 0; while ($r = mysqli_fetch_assoc($terbaru)): $no++; ?>
  <tr>
    <td><?= $no ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['judul']) ?></td>
    <td><?= tgl($r['tgl_pinjam']) ?></td><td><?= tgl($r['tgl_jatuh_tempo']) ?></td>
    <td><?= $r['status'] == 'kembali' ? 'Dikembalikan' : 'Dipinjam' ?></td>
  </tr>
  <?php endwhile; ?>
</table>
</div>
<?php include '../footer.php'; ?>
