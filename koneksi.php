<?php
// Konfigurasi koneksi database (XAMPP default: user root, password kosong)
define('BASE', '/perpustakaan');
define('DENDA_PER_HARI', 1000);
define('LAMA_PINJAM', 7);

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    $conn = mysqli_connect('localhost', 'root', '', 'db_perpustakaan');
    mysqli_set_charset($conn, 'utf8mb4');
} catch (Exception $ex) {
    die('Koneksi database gagal. Pastikan MySQL di XAMPP sudah jalan dan database.sql sudah diimport.');
}

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }

// jalankan query prepared statement, return hasil (SELECT) atau statement
function q($conn, $sql, $types = '', $params = []) {
    $st = mysqli_prepare($conn, $sql);
    if ($types) mysqli_stmt_bind_param($st, $types, ...$params);
    mysqli_stmt_execute($st);
    $r = mysqli_stmt_get_result($st);
    return $r ? $r : $st;
}
function rupiah($n) { return 'Rp ' . number_format($n, 0, ',', '.'); }
function tgl($d) { return $d ? date('d-m-Y', strtotime($d)) : '-'; }
