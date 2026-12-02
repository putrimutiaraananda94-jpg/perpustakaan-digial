<?php
require '../config/koneksi.php';
require '../config/auth.php';
wajib_login('admin');
if ($_SERVER['REQUEST_METHOD'] != 'POST') { header('Location: ../views/admin/buku.php'); exit; }

$aksi = $_POST['aksi'] ?? '';
$id = (int)($_POST['id'] ?? 0);
try {
    if ($aksi == 'hapus') {
        q($conn, "DELETE FROM buku WHERE id = ?", 'i', [$id]);
        flash('success', 'Data buku berhasil dihapus.');
    } else {
        $kode = trim($_POST['kode_buku'] ?? '');
        $judul = trim($_POST['judul'] ?? '');
        $penulis = trim($_POST['penulis'] ?? '');
        $penerbit = trim($_POST['penerbit'] ?? '');
        $tahun = (int)($_POST['tahun'] ?? 0);
        $kat = (int)($_POST['kategori_id'] ?? 0);
        $rak = (int)($_POST['rak_id'] ?? 0);
        $stok = (int)($_POST['stok'] ?? 0);
        if ($kode == '' || $judul == '' || $penulis == '' || !$kat || !$rak || $stok < 0) {
            flash('danger', 'Data belum lengkap atau stok tidak valid.');
            header('Location: ../views/admin/buku.php' . ($id ? "?edit=$id" : '')); exit;
        }
        if ($id) {
            q($conn, "UPDATE buku SET kode_buku=?, judul=?, penulis=?, penerbit=?, tahun=?, kategori_id=?, rak_id=?, stok=? WHERE id=?",
              'ssssiiiii', [$kode, $judul, $penulis, $penerbit, $tahun, $kat, $rak, $stok, $id]);
            flash('success', 'Data buku berhasil diubah.');
        } else {
            q($conn, "INSERT INTO buku (kode_buku, judul, penulis, penerbit, tahun, kategori_id, rak_id, stok) VALUES (?,?,?,?,?,?,?,?)",
              'ssssiiii', [$kode, $judul, $penulis, $penerbit, $tahun, $kat, $rak, $stok]);
            flash('success', 'Buku baru berhasil ditambahkan.');
        }
    }
} catch (mysqli_sql_exception $ex) {
    if ($aksi == 'hapus') flash('danger', 'Buku tidak bisa dihapus karena sudah punya riwayat peminjaman.');
    else flash('danger', 'Gagal menyimpan. Kode buku mungkin sudah dipakai.');
}
header('Location: ../views/admin/buku.php');
