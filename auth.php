<?php
session_start();

function flash($tipe, $pesan) { $_SESSION['flash'] = [$tipe, $pesan]; }

// pengecekan login & role (middleware sederhana)
function wajib_login($role = null) {
    if (!isset($_SESSION['user'])) {
        header('Location: ' . BASE . '/login.php');
        exit;
    }
    if ($role && $_SESSION['user']['role'] != $role) {
        header('Location: ' . BASE . '/index.php');
        exit;
    }
}
