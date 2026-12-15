<?php
$judul = 'Beranda';
include 'includes/header.php';

$hari  = $pdo->query("SELECT COUNT(*) FROM transaksi WHERE tanggal = CURDATE()")->fetchColumn();
$antri = $pdo->query("SELECT COUNT(*) FROM transaksi WHERE status IN ('Antri','Dicuci')")->fetchColumn();
// ----- Cek status ambal (publik, memakai kode) -----
$kodeInput = trim((string)($_GET['kode'] ?? ''));
$hasil = null;
if ($kodeInput !== '') {
    $k = preg_replace('/[^A-Z0-9]/', '', strtoupper($kodeInput));
    if (strlen($k) === 9) $k = substr($k, 0, 3) . '-' . substr($k, 3);
    $q = $pdo->prepare("SELECT tipe, jumlah, status, tanggal, pelanggan FROM transaksi WHERE kode = ? AND kategori = 'Ambal'");
    $q->execute([$k]);
    $hasil = $q->fetch() ?: false;
}
?>
<section class="hero" style="background-image:url('assets/img/banner.jpg')">
  <div class="hero-isi">
    <h1>Motor kinclong, ambal wangi.</h1>
    <p>Cuci motor, cuci ambal dan karpet, serta air PDAM. Datang saja, kami kerjakan sesuai urutan.</p>
    <a class="btn oranye" href="https://wa.me/<?= e(NO_WA) ?>">Tanya via WhatsApp</a>
    <a class="btn putih" href="#cek-ambal">Cek status ambal</a>
  </div>
</section>

<section class="ringkas">
  <div><span class="angka"><?= e($hari) ?></span> cucian hari ini</div>
  <div><span class="angka"><?= e($antri) ?></span> sedang antre atau dicuci</div>
</section>

<section class="cek" id="cek-ambal">
  <h2>Cek status ambal</h2>
  <p class="catatan">Masukkan kode yang kami berikan saat ambal Anda diserahkan, contoh AMB-7K4Q2X.</p>
  <form method="get" action="index.php#cek-ambal" class="cari">
    <input type="text" name="kode" value="<?= e($kodeInput) ?>" placeholder="Kode cucian, contoh AMB-7K4Q2X" maxlength="20" autocomplete="off" aria-label="Kode cucian">
    <button class="btn kecil" type="submit">Cek status</button>
  </form>

  <?php if ($hasil === false): ?>
    <div class="notif galat" role="alert">Kode "<?= e($kodeInput) ?>" tidak ditemukan. Periksa kembali kodenya, atau <a href="https://wa.me/<?= e(NO_WA) ?>">hubungi kami lewat WhatsApp</a>.</div>
  <?php elseif ($hasil): ?>
    <?php
      $tahap = ['Antri' => 'Antri', 'Dicuci' => 'Sedang dicuci', 'Selesai' => 'Selesai'];
      $urut = array_keys($tahap);
      $idx = array_search($hasil['status'], $urut);
      $ket = [
        'Antri'   => ['Antri', 'Ambal Anda sudah tercatat dan menunggu giliran dicuci.'],
        'Dicuci'  => ['Belum selesai', 'Ambal Anda sedang dicuci.'],
        'Selesai' => ['Selesai', 'Ambal Anda sudah bisa diambil.'],
      ][$hasil['status']];
      $nama = $hasil['pelanggan'];
      $samar = mb_substr($nama, 0, 1) . '***';
    ?>
    <div class="hasil-cek" role="status">
      <p class="hasil-judul"><?= e($hasil['tipe']) ?>, <?= e($hasil['jumlah']) ?> m²</p>
      <p class="hasil-meta">Atas nama <?= e($samar) ?> &middot; masuk <?= e(date('d/m/Y', strtotime($hasil['tanggal']))) ?></p>
      <ol class="tahap">
        <?php foreach ($tahap as $key => $label): $i = array_search($key, $urut); ?>
          <li class="<?= $i < $idx ? 'lewat' : ($i === $idx ? 'kini' . ($key === 'Selesai' ? ' akhir' : '') : '') ?>"<?= $i === $idx ? ' aria-current="step"' : '' ?>><?= e($label) ?></li>
        <?php endforeach; ?>
      </ol>
      <p class="hasil-ket"><strong><?= e($ket[0]) ?>.</strong> <?= e($ket[1]) ?></p>
    </div>
  <?php endif; ?>
</section>

<?php foreach (['Motor' => ['Cuci motor', 'per unit'], 'Ambal' => ['Cuci ambal dan karpet', 'per m²']] as $kat => [$judulKat, $satuan]): ?>
<section>
  <h2><?= e($judulKat) ?></h2>
  <div class="kartu-grid">
    <?php foreach ($TIPE as $nama => [$k, $harga, $gbr]): if ($k !== $kat) continue; ?>
      <article class="kartu">
        <div class="kartu-gbr"><?php if ($gbr): ?><img src="assets/img/<?= e($gbr) ?>" alt="<?= e($nama) ?>" loading="lazy"><?php else: ?><span class="tanpa-foto">Belum ada foto</span><?php endif; ?></div>
        <h3><?= e($nama) ?></h3>
        <p><?= rupiah($harga) ?> <small><?= e($satuan) ?></small></p>
      </article>
    <?php endforeach; ?>
  </div>
</section>
<?php endforeach; ?>

<section>
  <h2>Layanan lain</h2>
  <ul class="lain">
    <?php foreach (array_keys($TAMBAHAN) as $t): if ($t === 'Tidak ada') continue; ?>
      <li><?= e($t) ?> <small><?= rupiah($TAMBAHAN[$t]) ?></small></li>
    <?php endforeach; ?>
    <li>Hidrolik jack</li>
    <li>Air PDAM</li>
  </ul>
</section>
<?php include 'includes/footer.php'; ?>
