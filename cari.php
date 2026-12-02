<?php
// dipanggil lewat AJAX dari katalog siswa, mengembalikan baris <tr>
require '../config/koneksi.php';
require '../config/auth.php';
wajib_login();

$kw = '%' . trim($_GET['q'] ?? '') . '%';
$kat = (int)($_GET['kategori'] ?? 0);
$sql = "SELECT b.*, k.nama_kategori, r.kode_rak FROM buku b
        INNER JOIN kategori k ON b.kategori_id = k.id
        INNER JOIN rak r ON b.rak_id = r.id
        WHERE (b.judul LIKE ? OR b.penulis LIKE ?)";
$types = 'ss'; $par = [$kw, $kw];
if ($kat) { $sql .= " AND b.kategori_id = ?"; $types .= 'i'; $par[] = $kat; }
$sql .= " ORDER BY b.judul";

$no = 0;
$res = q($conn, $sql, $types, $par);
while ($b = mysqli_fetch_assoc($res)) {
    $no++;
    $status = $b['stok'] > 0 ? '<span class="ok">Tersedia</span>' : '<span class="habis">Habis</span>';
    echo '<tr><td>' . $no . '</td><td>' . e($b['judul']) . '</td><td>' . e($b['penulis']) . '</td><td>'
       . e($b['nama_kategori']) . '</td><td>' . e($b['kode_rak']) . '</td><td>' . $b['stok'] . '</td><td>' . $status . '</td></tr>';
}
if ($no == 0) echo '<tr><td colspan="7" class="tengah">Buku tidak ditemukan.</td></tr>';
