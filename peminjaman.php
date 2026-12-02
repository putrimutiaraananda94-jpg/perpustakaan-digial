<?php
require '../../config/koneksi.php';
require '../../config/auth.php';
wajib_login('admin');
$judul = 'Peminjaman & Pengembalian';
$anggota = mysqli_fetch_all(q($conn, "SELECT id, username, nama, kelas FROM users WHERE role='siswa' ORDER BY nama"), MYSQLI_ASSOC);
$buku = mysqli_fetch_all(q($conn, "SELECT id, judul, stok FROM buku WHERE stok > 0 ORDER BY judul"), MYSQLI_ASSOC);
$aktif = q($conn, "SELECT p.*, u.nama, u.kelas, b.judul, DATEDIFF(CURDATE(), p.tgl_jatuh_tempo) AS telat
    FROM peminjaman p INNER JOIN users u ON p.user_id = u.id INNER JOIN buku b ON p.buku_id = b.id
    WHERE p.status = 'dipinjam' ORDER BY p.tgl_jatuh_tempo");
$selesai = q($conn, "SELECT p.*, u.nama, b.judul FROM peminjaman p
    INNER JOIN users u ON p.user_id = u.id INNER JOIN buku b ON p.buku_id = b.id
    WHERE p.status = 'kembali' ORDER BY p.tgl_kembali DESC, p.id DESC LIMIT 10");
include '../header.php';
?>
<div class="panel">
  <h3>Catat Peminjaman Baru</h3>
  <form method="post" action="../../actions/transaksi.php" data-validasi>
    <input type="hidden" name="aksi" value="pinjam">
    <div class="baris">
      <div><label>Anggota</label>
        <select name="user_id" required><option value="">-- pilih anggota --</option>
        <?php foreach ($anggota as $a): ?><option value="<?= $a['id'] ?>"><?= e($a['nama']) ?> (<?= e($a['username']) ?> - <?= e($a['kelas']) ?>)</option><?php endforeach; ?>
        </select></div>
      <div><label>Buku (hanya yang stoknya ada)</label>
        <select name="buku_id" required><option value="">-- pilih buku --</option>
        <?php foreach ($buku as $b): ?><option value="<?= $b['id'] ?>"><?= e($b['judul']) ?> (stok <?= $b['stok'] ?>)</option><?php endforeach; ?>
        </select></div>
      <div><label>Lama pinjam (hari)</label><input type="number" name="lama" id="lama" value="<?= LAMA_PINJAM ?>" min="1" max="14" required>
        <small>Jatuh tempo: <b id="tempo">-</b></small></div>
    </div>
    <button type="submit" class="btn">Pinjamkan</button>
    <small>&nbsp; Denda keterlambatan <?= rupiah(DENDA_PER_HARI) ?>/hari. Maksimal 3 buku per anggota.</small>
  </form>
</div>

<h3>Sedang Dipinjam</h3>
<div class="tabel-wrap">
<table>
  <tr><th>No</th><th>Peminjam</th><th>Buku</th><th>Tgl Pinjam</th><th>Jatuh Tempo</th><th>Keterangan</th><th>Aksi</th></tr>
  <?php $no = 0; while ($p = mysqli_fetch_assoc($aktif)): $no++; ?>
  <tr>
    <td><?= $no ?></td><td><?= e($p['nama']) ?> <small>(<?= e($p['kelas']) ?>)</small></td><td><?= e($p['judul']) ?></td>
    <td><?= tgl($p['tgl_pinjam']) ?></td><td><?= tgl($p['tgl_jatuh_tempo']) ?></td>
    <td><?php if ($p['telat'] > 0): ?><span class="habis">Telat <?= $p['telat'] ?> hari (<?= rupiah($p['telat'] * DENDA_PER_HARI) ?>)</span><?php else: ?><span class="ok">Masih aman</span><?php endif; ?></td>
    <td><form method="post" action="../../actions/transaksi.php" onsubmit="return confirm('Proses pengembalian buku ini?')">
      <input type="hidden" name="aksi" value="kembali"><input type="hidden" name="id" value="<?= $p['id'] ?>">
      <button class="btn kecil">Kembalikan</button></form></td>
  </tr>
  <?php endwhile; if ($no == 0): ?><tr><td colspan="7" class="tengah">Tidak ada buku yang sedang dipinjam.</td></tr><?php endif; ?>
</table>
</div>

<h3>10 Pengembalian Terakhir</h3>
<div class="tabel-wrap">
<table>
  <tr><th>No</th><th>Peminjam</th><th>Buku</th><th>Tgl Pinjam</th><th>Tgl Kembali</th><th>Denda</th></tr>
  <?php $no = 0; while ($p = mysqli_fetch_assoc($selesai)): $no++; ?>
  <tr><td><?= $no ?></td><td><?= e($p['nama']) ?></td><td><?= e($p['judul']) ?></td>
  <td><?= tgl($p['tgl_pinjam']) ?></td><td><?= tgl($p['tgl_kembali']) ?></td><td><?= rupiah($p['denda']) ?></td></tr>
  <?php endwhile; ?>
</table>
</div>
<?php include '../footer.php'; ?>
