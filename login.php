<?php
require '../config/koneksi.php';
require '../config/auth.php';

$username = trim($_POST['username'] ?? '');
$password = $_POST['password'] ?? '';

$d = null;
if ($username !== '' && $password !== '') {
    $d = mysqli_fetch_assoc(q($conn, "SELECT * FROM users WHERE username = ?", 's', [$username]));
}
if ($d && password_verify($password, $d['password'])) {
    session_regenerate_id(true);
    $_SESSION['user'] = ['id' => $d['id'], 'nama' => $d['nama'], 'role' => $d['role']];
    header('Location: ' . BASE . '/index.php');
} else {
    flash('danger', 'Username atau password salah!');
    header('Location: ' . BASE . '/login.php');
}
