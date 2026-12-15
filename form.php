<?php
$judul = 'Catat Cucian';
include 'includes/header.php';
cek_admin();

$id = (int)($_GET['id'] ?? 0);
$data = ['pelanggan'=>'','tipe'=>'','jumlah'=>1,'tambahan'=>'Tidak ada','catatan'=>'','status'=>'Antri','tanggal'=>date('Y-m-d')];
$error = '';

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM transaksi WHERE id = ?");
    $stmt->execute([$id]);
    $data = $stmt->fetch();
    if (!$data) { $_SESSION['pesan'] = 'Data tidak ditemukan.'; header('Location: data.php'); exit; }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = [
        'pelanggan' => trim($_POST['pelanggan'] ?? ''),
        'tipe'      => $_POST['tipe'] ?? '',
        'jumlah'    => (int)($_POST['jumlah'] ?? 0),
        'tambahan'  => $_POST['tambahan'] ?? 'Tidak ada',
        'catatan'   => trim($_POST['catatan'] ?? ''),
        'status'    => $_POST['status'] ?? 'Antri',
        'tanggal'   => $_POST['tanggal'] ?? date('Y-m-d'),
    ];
    if ($data['pelanggan'] === '' || !isset($TIPE[$data['tipe']])) {
        $error = 'Nama pelanggan dan tipe wajib diisi.';
    } elseif ($data['jumlah'] < 1) {
        $error = 'Jumlah minimal 1.';
    } elseif (!isset($TAMBAHAN[$data['tambahan']]) || !in_array($data['status'], ['Antri','Dicuci','Selesai'])) {
        $error = 'Tambahan atau status tidak valid.';
    } else {
        [$kategori, $harga] = $TIPE[$data['tipe']];
        $data['kategori'] = $kategori;
        $data['total'] = $harga * $data['jumlah'] + $TAMBAHAN[$data['tambahan']];
        if ($id) {
            $pdo->prepare("UPDATE transaksi SET pelanggan=:pelanggan, kategori=:kategori, tipe=:tipe, jumlah=:jumlah, tambahan=:tambahan, catatan=:catatan, total=:total, status=:status, tanggal=:tanggal WHERE id=:id")
                ->execute($data + ['id' => $id]);
            $_SESSION['pesan'] = 'Perubahan untuk ' . $data['pelanggan'] . ' tersimpan.';
        } else {
            $kode = buat_kode($pdo, $kategori);
            $pdo->prepare("INSERT INTO transaksi (kode, pelanggan, kategori, tipe, jumlah, tambahan, catatan, total, status, tanggal) VALUES (:kode, :pelanggan, :kategori, :tipe, :jumlah, :tambahan, :catatan, :total, :status, :tanggal)")
                ->execute($data + ['kode' => $kode]);
            $_SESSION['pesan'] = 'Cucian ' . $data['pelanggan'] . ' masuk antrean. Kode cek: ' . $kode
                . ($kategori === 'Ambal' ? ' (berikan ke pelanggan untuk cek status di beranda)' : '');
        }
        header('Location: data.php'); exit;
    }
}
?>
<h1><?= $id ? 'Ubah data cucian' : 'Catat cucian baru' ?></h1>
<?php if ($error): ?><div class="notif galat" role="alert"><?= e($error) ?></div><?php endif; ?>

<form method="post" class="form" id="form-cucian" novalidate>
  <label>Nama pelanggan
    <input type="text" name="pelanggan" value="<?= e($data['pelanggan']) ?>" maxlength="80" required>
  </label>
  <label>Tipe
    <select name="tipe" id="tipe" required>
      <option value="">Pilih tipe motor atau ambal</option>
      <?php foreach (['Motor' => 'Motor', 'Ambal' => 'Ambal dan karpet'] as $kat => $label): ?>
        <optgroup label="<?= e($label) ?>">
        <?php foreach ($TIPE as $nama => [$k, $harga]): if ($k !== $kat) continue; ?>
          <option value="<?= e($nama) ?>" data-harga="<?= $harga ?>" data-kat="<?= e($k) ?>" <?= $data['tipe'] === $nama ? 'selected' : '' ?>><?= e($nama) ?> (<?= rupiah($harga) ?>/<?= $k === 'Ambal' ? 'm²' : 'unit' ?>)</option>
        <?php endforeach; ?>
        </optgroup>
      <?php endforeach; ?>
    </select>
  </label>
  <div class="dua-kolom">
    <label><span id="label-jumlah">Jumlah</span>
      <input type="number" name="jumlah" id="jumlah" value="<?= e($data['jumlah']) ?>" min="1" required>
    </label>
    <label>Layanan tambahan
      <select name="tambahan" id="tambahan">
        <?php foreach ($TAMBAHAN as $nama => $harga): ?>
          <option value="<?= e($nama) ?>" data-harga="<?= $harga ?>" <?= $data['tambahan'] === $nama ? 'selected' : '' ?>><?= e($nama) ?><?= $harga ? ' (+' . rupiah($harga) . ')' : '' ?></option>
        <?php endforeach; ?>
      </select>
    </label>
  </div>
  <label>Catatan (plat motor, ukuran, atau ciri ambal)
    <input type="text" name="catatan" value="<?= e($data['catatan']) ?>" maxlength="120">
  </label>
  <div class="dua-kolom">
    <label>Status
      <select name="status">
        <?php foreach (['Antri','Dicuci','Selesai'] as $s): ?>
          <option <?= $data['status'] === $s ? 'selected' : '' ?>><?= $s ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Tanggal
      <input type="date" name="tanggal" value="<?= e($data['tanggal']) ?>" required>
    </label>
  </div>
  <p class="total-box">Perkiraan total: <strong id="total">Rp 0</strong></p>
  <div class="tombol">
    <button type="submit" class="btn"><?= $id ? 'Simpan perubahan' : 'Simpan cucian' ?></button>
    <a href="data.php" class="btn batal">Batal</a>
  </div>
</form>
<?php include 'includes/footer.php'; ?>
