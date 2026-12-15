<?php
require_once 'config/koneksi.php';
require_once 'includes/auth.php';
cek_admin();
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $pdo->prepare("DELETE FROM transaksi WHERE id = ?")->execute([$id]);
    $_SESSION['pesan'] = 'Data cucian dihapus.';
}
header('Location: data.php');
exit;
