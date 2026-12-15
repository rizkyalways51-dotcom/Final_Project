-- Untuk database yang SUDAH berisi data (tidak menghapus apa pun).
-- Jalankan di phpMyAdmin pada database db_rizkyjaya. Jika memakai database.sql baru, file ini tidak perlu.
ALTER TABLE transaksi ADD COLUMN kode VARCHAR(12) NULL AFTER id;
UPDATE transaksi SET kode = CONCAT(IF(kategori = 'Ambal', 'AMB', 'MTR'), '-', UPPER(SUBSTRING(MD5(CONCAT(id, RAND())), 1, 6))) WHERE kode IS NULL;
ALTER TABLE transaksi MODIFY kode VARCHAR(12) NOT NULL;
ALTER TABLE transaksi ADD UNIQUE (kode);
