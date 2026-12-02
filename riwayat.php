<?php
require '../../config/koneksi.php';
require '../../config/auth.php';
wajib_login('siswa');
$judul = 'Riwayat Peminjaman';
$data = q($conn, "SELECT p.*, b.judul, b.penulis, DATEDIFF(CURDATE(), p.tgl_jatuh_tempo) AS telat
    FROM peminjaman p INNER JOIN buku b ON p.buku_id = b.id
    WHERE p.user_id = ? ORDER BY p.tgl_pinjam DESC, p.id DESC", 'i', [$_SESSION['user']['id']]);
include '../header.php';
?>
<div class="tabel-wrap">
<table>
  <tr><th>No</th><th>Judul Buku</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Tgl Kembali</th><th>Status</th><th>Denda</th></tr>
  <?php $no = 0; while ($r = mysqli_fetch_assoc($data)): $no++; ?>
  <tr>
    <td><?= $no ?></td><td><?= e($r['judul']) ?></td><td><?= tgl($r['tgl_pinjam']) ?></td>
    <td><?= tgl($r['tgl_jatuh_tempo']) ?></td><td><?= tgl($r['tgl_kembali']) ?></td>
    <td><?= $r['status'] == 'kembali' ? 'Dikembalikan' : ($r['telat'] > 0 ? '<span class="habis">Terlambat</span>' : 'Dipinjam') ?></td>
    <td><?= $r['status'] == 'kembali' ? rupiah($r['denda']) : ($r['telat'] > 0 ? rupiah($r['telat'] * DENDA_PER_HARI) . ' (sementara)' : '-') ?></td>
  </tr>
  <?php endwhile; if ($no == 0): ?><tr><td colspan="7" class="tengah">Belum ada riwayat peminjaman.</td></tr><?php endif; ?>
</table>
</div>
<?php include '../footer.php'; ?>
