<?php
require 'config/koneksi.php';
require 'config/auth.php';
if (!isset($_SESSION['user'])) { header('Location: login.php'); exit; }
if ($_SESSION['user']['role'] == 'admin') header('Location: views/admin/dashboard.php');
else header('Location: views/siswa/katalog.php');
