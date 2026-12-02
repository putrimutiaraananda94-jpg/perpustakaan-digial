SISTEM MANAJEMEN PERPUSTAKAAN & E-CATALOG BUKU DIGITAL
Capstone Project Pemrograman Web - XI PPLG (Opsi B)
Stack: HTML, CSS, JavaScript (AJAX), PHP Native, MySQL

CARA MENJALANKAN DI XAMPP
1. Extract folder "perpustakaan" ke C:\xampp\htdocs\
2. Buka XAMPP Control Panel, Start Apache dan MySQL
3. Buka http://localhost/phpmyadmin -> tab Import -> pilih database.sql -> Go
4. Buka http://localhost/perpustakaan/

AKUN CONTOH
Admin : admin   / admin123
Siswa : 2425001 / siswa123 (juga 2425002, 2425003, 2425004)

CATATAN
- Jika nama folder diganti, ubah konstanta BASE di config/koneksi.php
- Jika MySQL pakai password, ubah di config/koneksi.php
- Denda Rp1.000/hari, lama pinjam default 7 hari, maksimal 3 buku aktif per anggota

STRUKTUR FOLDER
config/   koneksi database & session guard
actions/  proses simpan, hapus, login, transaksi, pencarian AJAX
views/    halaman admin/ dan siswa/
assets/   style.css dan app.js
database.sql  struktur tabel + data sampel (5 tabel berelasi FK)
