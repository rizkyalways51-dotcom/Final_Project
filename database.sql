CREATE DATABASE IF NOT EXISTS db_rizkyjaya CHARACTER SET utf8mb4;
USE db_rizkyjaya;

DROP TABLE IF EXISTS transaksi;
DROP TABLE IF EXISTS tipe;
DROP TABLE IF EXISTS admin;
CREATE TABLE transaksi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  kode VARCHAR(12) NOT NULL UNIQUE,
  pelanggan VARCHAR(80) NOT NULL,
  kategori ENUM('Motor','Ambal') NOT NULL,
  tipe VARCHAR(40) NOT NULL,
  jumlah INT NOT NULL DEFAULT 1,
  tambahan VARCHAR(30) NOT NULL DEFAULT 'Tidak ada',
  catatan VARCHAR(120) DEFAULT '',
  total INT NOT NULL DEFAULT 0,
  status ENUM('Antri','Dicuci','Selesai') NOT NULL DEFAULT 'Antri',
  tanggal DATE NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO transaksi (kode, pelanggan, kategori, tipe, jumlah, tambahan, catatan, total, status, tanggal) VALUES
('MTR-7K4Q2X', 'Budi', 'Motor', 'Matic', 1, 'Salju foam', 'KT 1234 AB', 20000, 'Selesai', CURDATE()),
('MTR-B9D3HM', 'Rina', 'Motor', 'Sport', 1, 'Tidak ada', 'KT 5678 CD', 20000, 'Dicuci', CURDATE()),
('AMB-4R8TWN', 'Pak Andi', 'Ambal', 'Karpet Sutra', 6, 'Tidak ada', 'Ambal ruang tamu', 150000, 'Antri', CURDATE()),
('AMB-6N2PYC', 'Sari', 'Ambal', 'Karpet Rasfur', 4, 'Tidak ada', 'Ambal kamar', 60000, 'Antri', CURDATE());

CREATE TABLE tipe (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(40) NOT NULL UNIQUE,
  kategori ENUM('Motor','Ambal') NOT NULL,
  harga INT NOT NULL DEFAULT 0,
  gambar VARCHAR(80) DEFAULT NULL,
  aktif TINYINT(1) NOT NULL DEFAULT 1
);

INSERT INTO tipe (nama, kategori, harga, gambar) VALUES
('Matic','Motor',15000,'motor-matic.png'),
('Klasik','Motor',15000,'motor-klasik.png'),
('Sport','Motor',20000,'motor-sport.png'),
('Trail','Motor',20000,'motor-trail.png'),
('Vespa','Motor',15000,'motor-vespa.png'),
('Cruiser','Motor',25000,'motor-cruiser.png'),
('Ambal Permadani','Ambal',10000,'ambal-permadani.jpg'),
('Ambal Malaysia','Ambal',12000,'ambal-malaysia.jpg'),
('Karpet Poliester','Ambal',8000,'karpet-poliester.jpg'),
('Karpet Rasfur','Ambal',15000,'karpet-rasfur.jpg'),
('Karpet Sutra','Ambal',25000,'karpet-sutra.jpg'),
('Karpet Klasik','Ambal',10000,'karpet-klasik.jpg');

CREATE TABLE admin (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(30) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL
);

-- Login awal: username admin, password admin123 (segera ganti, lihat README)
INSERT INTO admin (username, password) VALUES ('admin', '$2y$12$uw/Bv3Zx9rvrFpPJkCKxdubdR0J8UXNLxmBMda12KHFLg6kfegsBK');
