<?php
// dipakai semua halaman di dalam folder views/
$u = $_SESSION['user'];
$f = $_SESSION['flash'] ?? null; unset($_SESSION['flash']);
$hal = basename($_SERVER['PHP_SELF']);
function aktif($h) { global $hal; return $hal == $h ? 'class="aktif"' : ''; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul) ?> - Perpustakaan</title>
<link rel="stylesheet" href="<?= BASE ?>/assets/style.css">
</head>
<body>
<div class="topbar">
  <div class="logo">Perpustakaan SMKN 1 Depok</div>
  <div class="user"><?= e($u['nama']) ?> (<?= e($u['role']) ?>) | <a href="<?= BASE ?>/logout.php">Logout</a></div>
</div>
<ul class="menu">
<?php if ($u['role'] == 'admin'): ?>
  <li><a <?= aktif('dashboard.php') ?> href="<?= BASE ?>/views/admin/dashboard.php">Dashboard</a></li>
  <li><a <?= aktif('buku.php') ?> href="<?= BASE ?>/views/admin/buku.php">Data Buku</a></li>
  <li><a <?= aktif('kategori.php') ?> href="<?= BASE ?>/views/admin/kategori.php">Kategori & Rak</a></li>
  <li><a <?= aktif('anggota.php') ?> href="<?= BASE ?>/views/admin/anggota.php">Anggota</a></li>
  <li><a <?= aktif('peminjaman.php') ?> href="<?= BASE ?>/views/admin/peminjaman.php">Peminjaman</a></li>
  <li><a <?= aktif('laporan.php') ?> href="<?= BASE ?>/views/admin/laporan.php">Laporan</a></li>
<?php else: ?>
  <li><a <?= aktif('katalog.php') ?> href="<?= BASE ?>/views/siswa/katalog.php">Katalog Buku</a></li>
  <li><a <?= aktif('riwayat.php') ?> href="<?= BASE ?>/views/siswa/riwayat.php">Riwayat Pinjam</a></li>
<?php endif; ?>
</ul>
<div class="isi">
<h2><?= e($judul) ?></h2>
<?php if ($f): ?><div class="alert <?= e($f[0]) ?>"><?= e($f[1]) ?></div><?php endif; ?>
