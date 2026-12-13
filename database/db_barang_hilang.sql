CREATE DATABASE IF NOT EXISTS db_barang_hilang CHARACTER SET utf8mb4;
USE db_barang_hilang;
DROP TABLE IF EXISTS barang;
CREATE TABLE barang (
  id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  nama_barang VARCHAR(100) NOT NULL,
  lokasi VARCHAR(100) NOT NULL,
  tanggal DATE NOT NULL,
  deskripsi TEXT NOT NULL,
  status ENUM('Hilang','Ditemukan','Dikembalikan') NOT NULL DEFAULT 'Hilang'
);
INSERT INTO barang (nama_barang,lokasi,tanggal,deskripsi,status) VALUES
('Botol minum biru','Perpustakaan','2026-12-01','Ada stiker bintang di tutupnya','Hilang'),
('Kunci motor','Parkiran Gedung A','2026-12-03','Gantungan kunci warna merah','Ditemukan'),
('Flashdisk 16 GB','Lab Komputer','2026-12-05','Warna hitam, tanpa penutup','Ditemukan'),
('Jaket abu-abu','Ruang Kelas 3','2026-12-07','Ukuran L','Dikembalikan');
