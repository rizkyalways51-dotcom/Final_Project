<?php
require_once 'config/koneksi.php';
require_once 'includes/auth.php';
cek_admin();
$id = (int)($_GET['id'] ?? 0);
$s  = $_GET['s'] ?? '';
if ($id && in_array($s, ['Dicuci', 'Selesai'])) {
    $pdo->prepare("UPDATE transaksi SET status = ? WHERE id = ?")->execute([$s, $id]);
    $_SESSION['pesan'] = 'Status diubah menjadi ' . $s . '.';
}
header('Location: data.php');
exit;
