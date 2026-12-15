<?php
require_once 'config/koneksi.php';
require_once 'includes/auth.php';
cek_admin();
$id = (int)($_GET['id'] ?? 0);
if ($id) {
    $stmt = $pdo->prepare("SELECT gambar FROM tipe WHERE id = ?");
    $stmt->execute([$id]);
    $gbr = $stmt->fetchColumn();
    $pdo->prepare("DELETE FROM tipe WHERE id = ?")->execute([$id]);
    if ($gbr && strpos($gbr, 'tipe-') === 0) @unlink(__DIR__ . '/assets/img/' . $gbr);
    $_SESSION['pesan'] = 'Tipe dihapus. Riwayat cucian lama tidak terpengaruh.';
}
header('Location: tipe.php');
exit;
