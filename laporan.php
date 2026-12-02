<?php
require '../../config/koneksi.php';
require '../../config/auth.php';
wajib_login('admin');
$judul = 'Laporan Peminjaman';

$dari = $_GET['dari'] ?? date('Y-m-01', strtotime('-2 month'));
$sampai = $_GET['sampai'] ?? date('Y-m-d');
$status = $_GET['status'] ?? '';
if ($dari > $sampai) { $t = $dari; $dari = $sampai; $sampai = $t; }

$sql = "SELECT p.*, u.nama, u.kelas, b.judul FROM peminjaman p
    INNER JOIN users u ON p.user_id = u.id INNER JOIN buku b ON p.buku_id = b.id
    WHERE p.tgl_pinjam BETWEEN ? AND ?";
$types = 'ss'; $par = [$dari, $sampai];
if ($status == 'dipinjam' || $status == 'kembali') { $sql .= " AND p.status = ?"; $types .= 's'; $par[] = $status; }
$sql .= " ORDER BY p.tgl_pinjam DESC, p.id DESC";
$data = mysqli_fetch_all(q($conn, $sql, $types, $par), MYSQLI_ASSOC);

$rekap = q($conn, "SELECT DATE_FORMAT(tgl_pinjam, '%Y-%m') AS bulan, COUNT(*) AS jml, SUM(denda) AS total_denda
    FROM peminjaman WHERE tgl_pinjam BETWEEN ? AND ? GROUP BY bulan ORDER BY bulan", 'ss', [$dari, $sampai]);
$total_denda = array_sum(array_column($data, 'denda'));
include '../header.php';
?>
<form method="get" class="cari-form tidak-dicetak">
  Dari <input type="date" name="dari" value="<?= e($dari) ?>">
  sampai <input type="date" name="sampai" value="<?= e($sampai) ?>">
  <select name="status">
    <option value="">Semua status</option>
    <option value="dipinjam" <?= $status == 'dipinjam' ? 'selected' : '' ?>>Dipinjam</option>
    <option value="kembali" <?= $status == 'kembali' ? 'selected' : '' ?>>Dikembalikan</option>
  </select>
  <button class="btn" type="submit">Tampilkan</button>
  <button class="btn abu" type="button" onclick="window.print()">Cetak</button>
</form>

<p class="judul-cetak">Periode: <?= tgl($dari) ?> s/d <?= tgl($sampai) ?></p>
<div class="tabel-wrap">
<table>
  <tr><th>No</th><th>Tgl Pinjam</th><th>Peminjam</th><th>Kelas</th><th>Buku</th><th>Jatuh Tempo</th><th>Tgl Kembali</th><th>Denda</th></tr>
  <?php $no = 0; foreach ($data as $r): $no++; ?>
  <tr><td><?= $no ?></td><td><?= tgl($r['tgl_pinjam']) ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['kelas']) ?></td>
  <td><?= e($r['judul']) ?></td><td><?= tgl($r['tgl_jatuh_tempo']) ?></td><td><?= tgl($r['tgl_kembali']) ?></td><td><?= rupiah($r['denda']) ?></td></tr>
  <?php endforeach; if ($no == 0): ?><tr><td colspan="8" class="tengah">Tidak ada data pada periode ini.</td></tr><?php endif; ?>
  <tr><th colspan="7" style="text-align:right">Total Denda</th><th><?= rupiah($total_denda) ?></th></tr>
</table>
</div>

<h3>Rekap Per Bulan</h3>
<table class="kecil-tabel">
  <tr><th>Bulan</th><th>Jumlah Transaksi</th><th>Total Denda</th></tr>
  <?php while ($r = mysqli_fetch_assoc($rekap)): ?>
  <tr><td><?= e(date('m-Y', strtotime($r['bulan'] . '-01'))) ?></td><td><?= $r['jml'] ?></td><td><?= rupiah($r['total_denda']) ?></td></tr>
  <?php endwhile; ?>
</table>
<?php include '../footer.php'; ?>
