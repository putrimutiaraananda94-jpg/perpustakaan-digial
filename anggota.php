<?php
require '../config/koneksi.php';
require '../config/auth.php';
wajib_login('admin');
if ($_SERVER['REQUEST_METHOD'] != 'POST') { header('Location: ../views/admin/anggota.php'); exit; }

$aksi = $_POST['aksi'] ?? '';
$id = (int)($_POST['id'] ?? 0);
try {
    if ($aksi == 'hapus') {
        q($conn, "DELETE FROM users WHERE id=? AND role='siswa'", 'i', [$id]);
        flash('success', 'Anggota berhasil dihapus.');
    } else {
        $nis = trim($_POST['username'] ?? '');
        $nama = trim($_POST['nama'] ?? '');
        $kelas = trim($_POST['kelas'] ?? '');
        $pass = $_POST['password'] ?? '';
        if ($nis == '' || $nama == '' || (!$id && $pass == '')) {
            flash('danger', 'NIS, nama, dan password (untuk anggota baru) wajib diisi.');
            header('Location: ../views/admin/anggota.php' . ($id ? "?edit=$id" : '')); exit;
        }
        if ($id) {
            q($conn, "UPDATE users SET username=?, nama=?, kelas=? WHERE id=? AND role='siswa'", 'sssi', [$nis, $nama, $kelas, $id]);
            if ($pass != '') q($conn, "UPDATE users SET password=? WHERE id=?", 'si', [password_hash($pass, PASSWORD_DEFAULT), $id]);
            flash('success', 'Data anggota berhasil diubah.');
        } else {
            q($conn, "INSERT INTO users (username, password, nama, kelas, role) VALUES (?,?,?,?,'siswa')",
              'ssss', [$nis, password_hash($pass, PASSWORD_DEFAULT), $nama, $kelas]);
            flash('success', 'Anggota baru berhasil ditambahkan.');
        }
    }
} catch (mysqli_sql_exception $ex) {
    flash('danger', 'Gagal. NIS sudah terdaftar atau anggota masih punya riwayat peminjaman.');
}
header('Location: ../views/admin/anggota.php');
