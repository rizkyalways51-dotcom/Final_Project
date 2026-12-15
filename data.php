<?php
$judul = 'Daftar Cucian';
include 'includes/header.php';
cek_admin();

$ringkas = $pdo->query("SELECT COALESCE(SUM(total),0) AS omzet, COUNT(*) AS jml FROM transaksi WHERE tanggal = CURDATE() AND status = 'Selesai'")->fetch();
$cari = trim($_GET['cari'] ?? '');
$status = $_GET['status'] ?? '';
$sql = "SELECT * FROM transaksi WHERE 1=1";
$par = [];
if ($cari !== '') { $sql .= " AND (pelanggan LIKE :q1 OR tipe LIKE :q2 OR catatan LIKE :q3 OR kode LIKE :q4)"; foreach (['q1','q2','q3','q4'] as $n) { $par[':' . $n] = "%$cari%"; } }
if (in_array($status, ['Antri','Dicuci','Selesai'])) { $sql .= " AND status = :s"; $par[':s'] = $status; }
$sql .= " ORDER BY tanggal DESC, id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($par);
$rows = $stmt->fetchAll();
?>

<section class="ringkas admin-ringkas">
  <div><span class="angka"><?= rupiah($ringkas['omzet']) ?></span> pemasukan hari ini <small>(dari <?= e($ringkas['jml']) ?> cucian selesai)</small></div>
</section>
<div class="baris-judul">
  <h1>Daftar Cucian</h1>
  <a class="btn" href="form.php">Catat cucian</a>
</div>

<form class="cari" method="get">
  <input type="search" name="cari" value="<?= e($cari) ?>" placeholder="Cari nama, kode, tipe, atau catatan" aria-label="Cari">
  <select name="status" aria-label="Filter status">
    <option value="">Semua status</option>
    <?php foreach (['Antri','Dicuci','Selesai'] as $s): ?>
      <option <?= $status === $s ? 'selected' : '' ?>><?= $s ?></option>
    <?php endforeach; ?>
  </select>
  <button class="btn kecil" type="submit">Cari</button>
</form>

<?php if (!$rows): ?>
  <p class="kosong">Tidak ada cucian yang cocok. Ubah kata kunci atau catat cucian baru.</p>
<?php else: ?>
<div class="tabel-wrap">
<table class="responsif">
  <thead><tr><th>Tanggal</th><th>Pelanggan</th><th>Item</th><th class="kanan">Jumlah</th><th>Tambahan</th><th class="kanan">Total</th><th>Status</th><th>Aksi</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td data-label="Tanggal"><?= e(date('d/m/Y', strtotime($r['tanggal']))) ?></td>
      <td data-label="Pelanggan"><span><strong><?= e($r['pelanggan']) ?></strong><br><small>Kode: <?= e($r['kode']) ?></small><?php if ($r['catatan']): ?><br><small><?= e($r['catatan']) ?></small><?php endif; ?></span></td>
      <td data-label="Item"><span><?= e($r['tipe']) ?> <small>(<?= e($r['kategori']) ?>)</small></span></td>
      <td data-label="Jumlah" class="kanan"><?= e($r['jumlah']) ?> <?= $r['kategori'] === 'Ambal' ? 'm²' : 'unit' ?></td>
      <td data-label="Tambahan"><?= e($r['tambahan']) ?></td>
      <td data-label="Total" class="kanan"><strong><?= rupiah($r['total']) ?></strong></td>
      <td data-label="Status"><span class="status <?= strtolower($r['status']) ?>"><?= e($r['status']) ?></span></td>
      <td class="aksi">
        <?php if ($r['status'] === 'Antri'): ?><a href="status.php?id=<?= $r['id'] ?>&s=Dicuci">Mulai cuci</a>
        <?php elseif ($r['status'] === 'Dicuci'): ?><a href="status.php?id=<?= $r['id'] ?>&s=Selesai">Tandai selesai</a><?php endif; ?>
        <a href="form.php?id=<?= $r['id'] ?>">Ubah</a>
        <a href="hapus.php?id=<?= $r['id'] ?>" class="hapus" data-nama="<?= e($r['pelanggan']) ?>">Hapus</a>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
