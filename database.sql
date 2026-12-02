CREATE DATABASE IF NOT EXISTS db_perpustakaan;
USE db_perpustakaan;
DROP TABLE IF EXISTS peminjaman, buku, rak, kategori, users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(30) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  kelas VARCHAR(20) DEFAULT NULL,
  role ENUM('admin','siswa') NOT NULL DEFAULT 'siswa'
);
CREATE TABLE kategori (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(50) NOT NULL
);
CREATE TABLE rak (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode_rak VARCHAR(10) NOT NULL,
  lokasi VARCHAR(50) DEFAULT NULL
);
CREATE TABLE buku (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode_buku VARCHAR(20) NOT NULL UNIQUE,
  judul VARCHAR(150) NOT NULL,
  penulis VARCHAR(100) NOT NULL,
  penerbit VARCHAR(100) DEFAULT NULL,
  tahun YEAR DEFAULT NULL,
  kategori_id INT NOT NULL,
  rak_id INT NOT NULL,
  stok INT NOT NULL DEFAULT 0,
  FOREIGN KEY (kategori_id) REFERENCES kategori(id),
  FOREIGN KEY (rak_id) REFERENCES rak(id)
);
CREATE TABLE peminjaman (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  buku_id INT NOT NULL,
  tgl_pinjam DATE NOT NULL,
  tgl_jatuh_tempo DATE NOT NULL,
  tgl_kembali DATE DEFAULT NULL,
  denda INT NOT NULL DEFAULT 0,
  status ENUM('dipinjam','kembali') NOT NULL DEFAULT 'dipinjam',
  FOREIGN KEY (user_id) REFERENCES users(id),
  FOREIGN KEY (buku_id) REFERENCES buku(id)
);

-- password admin: admin123 | password siswa: siswa123
INSERT INTO users (username,password,nama,kelas,role) VALUES
('admin','$2b$12$akKzB.wGO2cua0u4gyOpYO0GFYNYYtwVNk0N/qT8JabFbMDl8C7Yq','Petugas Perpustakaan',NULL,'admin'),
('2425001','$2b$12$lVxO84U0sxrG1BcZ3FgQWOPgUYYXBjzv5Jif5/ijEzWU95M50PdhO','Ahmad Fauzi','XI PPLG 1','siswa'),
('2425002','$2b$12$lVxO84U0sxrG1BcZ3FgQWOPgUYYXBjzv5Jif5/ijEzWU95M50PdhO','Bunga Lestari','XI PPLG 1','siswa'),
('2425003','$2b$12$lVxO84U0sxrG1BcZ3FgQWOPgUYYXBjzv5Jif5/ijEzWU95M50PdhO','Citra Dewi','XI PPLG 2','siswa'),
('2425004','$2b$12$lVxO84U0sxrG1BcZ3FgQWOPgUYYXBjzv5Jif5/ijEzWU95M50PdhO','Dimas Prasetyo','XI TKJ 1','siswa');

INSERT INTO kategori (nama_kategori) VALUES ('Pemrograman'),('Novel'),('Pelajaran'),('Sejarah'),('Komputer & Jaringan');
INSERT INTO rak (kode_rak,lokasi) VALUES ('A1','Lantai 1 - Kiri'),('A2','Lantai 1 - Kanan'),('B1','Lantai 2 - Kiri'),('B2','Lantai 2 - Kanan');

INSERT INTO buku (kode_buku,judul,penulis,penerbit,tahun,kategori_id,rak_id,stok) VALUES
('PRG-001','Belajar PHP dan MySQL untuk Pemula','Budi Raharjo','Informatika',2020,1,1,4),
('PRG-002','Dasar-Dasar HTML dan CSS','Andi Wijaya','Elex Media',2019,1,1,3),
('PRG-003','JavaScript untuk Pemula','Rina Kartika','Andi Offset',2021,1,1,2),
('PRG-004','Pemrograman Web dengan PHP Native','Hendra Saputra','Informatika',2022,1,1,0),
('NOV-001','Laskar Pelangi','Andrea Hirata','Bentang Pustaka',2005,2,3,3),
('NOV-002','Bumi Manusia','Pramoedya Ananta Toer','Hasta Mitra',1980,2,3,2),
('NOV-003','Negeri 5 Menara','Ahmad Fuadi','Gramedia',2009,2,3,5),
('PEL-001','Matematika Kelas XI','Tim Penyusun','Kemdikbud',2022,3,2,10),
('PEL-002','Bahasa Indonesia Kelas XI','Tim Penyusun','Kemdikbud',2022,3,2,8),
('SEJ-001','Sejarah Indonesia Modern','M.C. Ricklefs','Serambi',2008,4,4,2),
('KJ-001','Jaringan Komputer Dasar','Rudi Hartono','Informatika',2018,5,2,3),
('KJ-002','Administrasi Server Linux','Yoga Pratama','Andi Offset',2020,5,2,2);

INSERT INTO peminjaman (user_id,buku_id,tgl_pinjam,tgl_jatuh_tempo,tgl_kembali,denda,status) VALUES
(2,1,DATE_SUB(CURDATE(),INTERVAL 20 DAY),DATE_SUB(CURDATE(),INTERVAL 13 DAY),DATE_SUB(CURDATE(),INTERVAL 14 DAY),0,'kembali'),
(3,5,DATE_SUB(CURDATE(),INTERVAL 25 DAY),DATE_SUB(CURDATE(),INTERVAL 18 DAY),DATE_SUB(CURDATE(),INTERVAL 15 DAY),3000,'kembali'),
(2,3,DATE_SUB(CURDATE(),INTERVAL 10 DAY),DATE_SUB(CURDATE(),INTERVAL 3 DAY),NULL,0,'dipinjam'),
(3,4,DATE_SUB(CURDATE(),INTERVAL 3 DAY),DATE_ADD(CURDATE(),INTERVAL 4 DAY),NULL,0,'dipinjam'),
(4,2,DATE_SUB(CURDATE(),INTERVAL 1 DAY),DATE_ADD(CURDATE(),INTERVAL 6 DAY),NULL,0,'dipinjam');
-- stok disesuaikan dengan buku yang sedang dipinjam
UPDATE buku SET stok = stok - 1 WHERE id IN (2,3);
