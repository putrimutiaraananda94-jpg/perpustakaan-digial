<?php
require '../config/koneksi.php';
require '../config/auth.php';
wajib_login('admin');
if ($_SERVER['REQUEST_METHOD'] != 'POST') { header('Location: ../views/admin/kategori.php'); exit; }

$jenis = $_POST['jenis'] ?? '';
$aksi = $_POST['aksi'] ?? '';
$id = (int)($_POST['id'] ?? 0);
$nama = trim($_POST['nama'] ?? '');
$info = trim($_POST['info'] ?? '');

try {
    if ($jenis == 'kategori') {
        if ($aksi == 'hapus') q($conn, "DELETE FROM kategori WHERE id=?", 'i', [$id]);
        elseif ($nama != '') q($conn, "INSERT INTO kategori (nama_kategori) VALUES (?)", 's', [$nama]);
    } elseif ($jenis == 'rak') {
        if ($aksi == 'hapus') q($conn, "DELETE FROM rak WHERE id=?", 'i', [$id]);
        elseif ($nama != '') q($conn, "INSERT INTO rak (kode_rak, lokasi) VALUES (?,?)", 'ss', [$nama, $info]);
    }
    flash('success', 'Data berhasil diproses.');
} catch (mysqli_sql_exception $ex) {
    flash('danger', 'Data tidak bisa dihapus karena masih dipakai oleh data buku.');
}
header('Location: ../views/admin/kategori.php');
