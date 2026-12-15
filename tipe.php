<?php
$judul = 'Kelola Tipe';
include 'includes/header.php';
cek_admin();

$rows = $pdo->query("SELECT * FROM tipe ORDER BY kategori, id")->fetchAll();
?>
<div class="baris-judul">
  <h1>Kelola Tipe</h1>
  <a class="btn" href="tipe_form.php">Tambah tipe</a>
</div>
<p class="catatan">Tipe yang aktif muncul di beranda dan di form catat cucian. Tipe yang dinonaktifkan disembunyikan, riwayat cucian lama tetap aman.</p>

<?php if (!$rows): ?>
  <p class="kosong">Belum ada tipe. Tambahkan tipe motor atau ambal pertama.</p>
<?php else: ?>
<div class="tabel-wrap">
<table class="responsif">
  <thead><tr><th>Foto</th><th>Nama</th><th>Kategori</th><th class="kanan">Harga</th><th>Status</th><th>Aksi</th></tr></thead>
  <tbody>
  <?php foreach ($rows as $r): ?>
    <tr>
      <td class="thumb"><?php if ($r['gambar']): ?><img src="assets/img/<?= e($r['gambar']) ?>" alt="<?= e($r['nama']) ?>"><?php else: ?><span class="tanpa-foto">Belum ada foto</span><?php endif; ?></td>
      <td data-label="Nama"><strong><?= e($r['nama']) ?></strong></td>
      <td data-label="Kategori"><?= e($r['kategori']) ?></td>
      <td data-label="Harga" class="kanan"><span><?= rupiah($r['harga']) ?> <small><?= $r['kategori'] === 'Ambal' ? '/m²' : '/unit' ?></small></span></td>
      <td data-label="Status"><span class="status <?= $r['aktif'] ? 'selesai' : 'antri' ?>"><?= $r['aktif'] ? 'Aktif' : 'Nonaktif' ?></span></td>
      <td class="aksi">
        <a href="tipe_form.php?id=<?= $r['id'] ?>">Ubah</a>
        <a href="tipe_hapus.php?id=<?= $r['id'] ?>" class="hapus" data-nama="<?= e($r['nama']) ?>">Hapus</a>
      </td>
    </tr>
  <?php endforeach; ?>
  </tbody>
</table>
</div>
<?php endif; ?>
<?php include 'includes/footer.php'; ?>
