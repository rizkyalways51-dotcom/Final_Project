# Pencucian Motor & Ambal Rizky Jaya

UAS Pemrograman Web Dasar - UINSI Samarinda. HTML5 + CSS + JS, PHP Native + MySQL, tanpa framework.

Aplikasi pencatatan cucian motor (6 tipe) dan ambal/karpet (6 tipe): CRUD transaksi, pencarian, filter status, layanan tambahan (salju foam, semir ban), dan perhitungan total otomatis.

## Struktur
- index.php (beranda + daftar tipe dan harga), data.php (daftar), form.php (tambah/ubah), status.php, hapus.php
- config/koneksi.php (koneksi, data usaha)
- login.php, logout.php, tipe.php, tipe_form.php, tipe_hapus.php (admin)
- includes/ (header, footer), assets/ (css, js, img), database.sql

## Menjalankan
1. Taruh folder di htdocs (XAMPP) / www (Laragon).
2. Import database.sql lewat phpMyAdmin.
3. Edit nomor WA dan jam buka di config/koneksi.php.
4. Login admin: username `admin`, password `admin123` (segera ganti).
5. Tipe motor/ambal dan harganya dikelola dari menu Kelola Tipe.
6. Buka http://localhost/rizkyjaya/

## Login admin
Username `admin`, password `admin123`. Segera ganti: buat hash dengan file PHP sementara
`<?php echo password_hash('PASSWORD_BARU', PASSWORD_DEFAULT);` lalu jalankan di phpMyAdmin:
`UPDATE admin SET password = 'HASIL_HASH' WHERE username = 'admin';`

## Tampilan
Responsif untuk HP dan laptop; di layar kecil menu menjadi tombol hamburger.

## Cek status ambal
Setiap cucian yang dicatat admin mendapat kode unik (contoh AMB-7K4Q2X) yang tampil di pesan setelah menyimpan dan di Daftar Cucian.
Pelanggan memasukkan kode itu di kotak "Cek status ambal" pada beranda untuk melihat: Antri, Sedang dicuci (belum selesai), atau Selesai.
Jika database sudah terlanjur dipakai, jalankan `migrasi_kode.sql` (tidak menghapus data).
