<?php
ob_start(); // supaya redirect header() tetap bisa dipakai setelah HTML mulai ditulis
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/auth.php';
$halaman = basename($_SERVER['PHP_SELF']);
$admin = !empty($_SESSION['admin']);
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#0b4f7a">
  <title><?= e($judul ?? 'Beranda') ?> | <?= e(NAMA_USAHA) ?></title>
  <script>document.documentElement.className = 'js';</script>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="topbar" id="topbar">
  <a class="brand" href="index.php"><?= e(NAMA_USAHA) ?></a>
  <button type="button" class="menu-tombol" id="menu-tombol" aria-label="Buka menu" aria-expanded="false" aria-controls="menu-nav">
    <span></span><span></span><span></span>
  </button>
  <nav id="menu-nav" aria-label="Menu utama">
    <a href="index.php" class="<?= $halaman == 'index.php' ? 'aktif' : '' ?>">Beranda</a>
    <?php if ($admin): ?>
      <a href="data.php" class="<?= $halaman == 'data.php' ? 'aktif' : '' ?>">Daftar Cucian</a>
      <a href="form.php" class="<?= $halaman == 'form.php' ? 'aktif' : '' ?>">Catat Cucian</a>
      <a href="tipe.php" class="<?= in_array($halaman, ['tipe.php', 'tipe_form.php']) ? 'aktif' : '' ?>">Kelola Tipe</a>
      <a href="logout.php">Keluar</a>
    <?php else: ?>
      <a href="login.php" class="<?= $halaman == 'login.php' ? 'aktif' : '' ?>">Masuk Admin</a>
    <?php endif; ?>
  </nav>
</header>
<main class="wrap">
<?php if (!empty($_SESSION['pesan'])): ?>
  <div class="notif" role="status"<?= strpos($_SESSION['pesan'], 'Kode cek') !== false ? ' data-tetap' : '' ?>><?= e($_SESSION['pesan']) ?></div>
  <?php unset($_SESSION['pesan']); ?>
<?php endif; ?>
