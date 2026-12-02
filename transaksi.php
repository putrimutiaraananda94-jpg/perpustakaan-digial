<?php
require '../config/koneksi.php';
require '../config/auth.php';
wajib_login('admin');
if ($_SERVER['REQUEST_METHOD'] != 'POST') { header('Location: ../views/admin/peminjaman.php'); exit; }

$aksi = $_POST['aksi'] ?? '';
try {
    mysqli_begin_transaction($conn);
    if ($aksi == 'pinjam') {
        $user = (int)$_POST['user_id'];
        $buku = (int)$_POST['buku_id'];
        $lama = max(1, min(14, (int)$_POST['lama']));

        $b = mysqli_fetch_assoc(q($conn, "SELECT stok, judul FROM buku WHERE id=? FOR UPDATE", 'i', [$buku]));
        $aktif = mysqli_fetch_assoc(q($conn, "SELECT COUNT(*) n FROM peminjaman WHERE user_id=? AND status='dipinjam'", 'i', [$user]));
        $dobel = mysqli_fetch_assoc(q($conn, "SELECT COUNT(*) n FROM peminjaman WHERE user_id=? AND buku_id=? AND status='dipinjam'", 'ii', [$user, $buku]));

        if (!$b || $b['stok'] < 1) {
            mysqli_rollback($conn); flash('danger', 'Stok buku habis, transaksi ditolak.');
        } elseif ($aktif['n'] >= 3) {
            mysqli_rollback($conn); flash('danger', 'Anggota sudah meminjam 3 buku (batas maksimal).');
        } elseif ($dobel['n'] > 0) {
            mysqli_rollback($conn); flash('danger', 'Anggota masih meminjam buku yang sama.');
        } else {
            q($conn, "INSERT INTO peminjaman (user_id, buku_id, tgl_pinjam, tgl_jatuh_tempo) VALUES (?, ?, CURDATE(), DATE_ADD(CURDATE(), INTERVAL ? DAY))", 'iii', [$user, $buku, $lama]);
            q($conn, "UPDATE buku SET stok = stok - 1 WHERE id=?", 'i', [$buku]);
            mysqli_commit($conn);
            flash('success', 'Peminjaman berhasil dicatat.');
        }
    } elseif ($aksi == 'kembali') {
        $id = (int)$_POST['id'];
        $p = mysqli_fetch_assoc(q($conn, "SELECT * FROM peminjaman WHERE id=? FOR UPDATE", 'i', [$id]));
        if (!$p || $p['status'] != 'dipinjam') {
            mysqli_rollback($conn); flash('danger', 'Transaksi tidak ditemukan atau sudah dikembalikan.');
        } else {
            $telat = max(0, (int)floor((strtotime(date('Y-m-d')) - strtotime($p['tgl_jatuh_tempo'])) / 86400));
            $denda = $telat * DENDA_PER_HARI;
            q($conn, "UPDATE peminjaman SET status='kembali', tgl_kembali=CURDATE(), denda=? WHERE id=?", 'ii', [$denda, $id]);
            q($conn, "UPDATE buku SET stok = stok + 1 WHERE id=?", 'i', [$p['buku_id']]);
            mysqli_commit($conn);
            flash('success', $denda > 0 ? "Buku dikembalikan. Terlambat $telat hari, denda " . rupiah($denda) . "." : 'Buku dikembalikan tepat waktu.');
        }
    }
} catch (Exception $ex) {
    mysqli_rollback($conn);
    flash('danger', 'Terjadi kesalahan saat memproses transaksi.');
}
header('Location: ../views/admin/peminjaman.php');
