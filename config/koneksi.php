<?php
$host = 'localhost';
$user = 'root';
$pass = '';
$db   = 'db_rizkyjaya';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (PDOException $e) {
    die('Koneksi database gagal. Pastikan MySQL berjalan dan database.sql sudah diimpor.');
}

// ===== Data usaha (sesuaikan) =====
const NAMA_USAHA = 'Pencucian Motor & Ambal Rizky Jaya';
const ALAMAT     = 'Jl. PT. Ex Hima, Desa Loa Duri Ilir RT. 2, Kel. Loa Janan';
const JAM_BUKA   = 'Isi jam buka di config/koneksi.php';
const NO_WA      = '6282251742871'; // ganti nomor WhatsApp asli (format 62...)

// ===== Tipe layanan diambil dari tabel `tipe` (dikelola lewat menu Kelola Tipe) =====
// Bentuk: nama => [kategori, harga per satuan, gambar]. Motor per unit, Ambal per m2.
$TIPE = [];
foreach ($pdo->query("SELECT * FROM tipe WHERE aktif = 1 ORDER BY kategori, id") as $t) {
    $TIPE[$t['nama']] = [$t['kategori'], (int)$t['harga'], $t['gambar']];
}
// Layanan tambahan (harga contoh)
$TAMBAHAN = ['Tidak ada' => 0, 'Salju foam' => 5000, 'Semir ban' => 3000];

function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rupiah($n) { return 'Rp ' . number_format((int)$n, 0, ',', '.'); }

// Kode unik untuk cek status, contoh AMB-7K4Q2X (tanpa huruf/angka yang mirip: 0,O,1,I,L)
function buat_kode($pdo, $kategori) {
    $abc = 'ABCDEFGHJKMNPQRSTUVWXYZ23456789';
    $awal = ($kategori === 'Ambal' ? 'AMB' : 'MTR') . '-';
    for ($i = 0; $i < 10; $i++) {
        $k = $awal;
        for ($j = 0; $j < 6; $j++) $k .= $abc[random_int(0, strlen($abc) - 1)];
        $c = $pdo->prepare("SELECT COUNT(*) FROM transaksi WHERE kode = ?");
        $c->execute([$k]);
        if (!$c->fetchColumn()) return $k;
    }
    return $awal . strtoupper(bin2hex(random_bytes(3)));
}
