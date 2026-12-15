<?php
$judul = 'Form Tipe';
include 'includes/header.php';
cek_admin();

$id = (int)($_GET['id'] ?? 0);
$data = ['nama' => '', 'kategori' => 'Motor', 'harga' => 0, 'gambar' => null, 'aktif' => 1];
$error = '';

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM tipe WHERE id = ?");
    $stmt->execute([$id]);
    $data = $stmt->fetch();
    if (!$data) { $_SESSION['pesan'] = 'Tipe tidak ditemukan.'; header('Location: tipe.php'); exit; }
}
$gambarLama = $data['gambar'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data['nama']     = trim($_POST['nama'] ?? '');
    $data['kategori'] = $_POST['kategori'] ?? '';
    $data['harga']    = (int)($_POST['harga'] ?? 0);
    $data['aktif']    = isset($_POST['aktif']) ? 1 : 0;
    $gambarBaru = null;

    if ($data['nama'] === '') {
        $error = 'Nama tipe wajib diisi.';
    } elseif (!in_array($data['kategori'], ['Motor', 'Ambal'])) {
        $error = 'Kategori tidak valid.';
    } elseif ($data['harga'] < 0) {
        $error = 'Harga tidak boleh negatif.';
    }

    // Upload foto (opsional)
    if (!$error && !empty($_FILES['gambar']['name'])) {
        $f = $_FILES['gambar'];
        $boleh = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        $info = ($f['error'] === UPLOAD_ERR_OK) ? @getimagesize($f['tmp_name']) : false;
        if ($f['error'] !== UPLOAD_ERR_OK) {
            $error = 'Foto gagal diunggah. Coba lagi.';
        } elseif ($f['size'] > 2 * 1024 * 1024) {
            $error = 'Ukuran foto maksimal 2 MB.';
        } elseif (!$info || !isset($boleh[$info['mime']])) {
            $error = 'Foto harus berformat JPG, PNG, atau WebP.';
        } else {
            $gambarBaru = 'tipe-' . bin2hex(random_bytes(6)) . '.' . $boleh[$info['mime']];
            if (!move_uploaded_file($f['tmp_name'], __DIR__ . '/assets/img/' . $gambarBaru)) {
                $error = 'Foto tidak bisa disimpan. Cek izin folder assets/img.';
                $gambarBaru = null;
            }
        }
    }

    if (!$error) {
        $gambarFinal = $gambarBaru ?: $gambarLama;
        try {
            if ($id) {
                $pdo->prepare("UPDATE tipe SET nama=?, kategori=?, harga=?, gambar=?, aktif=? WHERE id=?")
                    ->execute([$data['nama'], $data['kategori'], $data['harga'], $gambarFinal, $data['aktif'], $id]);
            } else {
                $pdo->prepare("INSERT INTO tipe (nama, kategori, harga, gambar, aktif) VALUES (?,?,?,?,?)")
                    ->execute([$data['nama'], $data['kategori'], $data['harga'], $gambarFinal, $data['aktif']]);
            }
            // Hapus foto lama hanya jika itu hasil upload (diawali "tipe-")
            if ($gambarBaru && $gambarLama && strpos($gambarLama, 'tipe-') === 0) {
                @unlink(__DIR__ . '/assets/img/' . $gambarLama);
            }
            $_SESSION['pesan'] = 'Tipe "' . $data['nama'] . '" tersimpan.';
            header('Location: tipe.php'); exit;
        } catch (PDOException $ex) {
            if ($gambarBaru) @unlink(__DIR__ . '/assets/img/' . $gambarBaru);
            $error = $ex->getCode() == 23000 ? 'Nama "' . $data['nama'] . '" sudah dipakai. Gunakan nama lain.' : 'Data gagal disimpan. Coba lagi.';
        }
    }
}
?>
<h1><?= $id ? 'Ubah tipe' : 'Tambah tipe' ?></h1>
<?php if ($error): ?><div class="notif galat" role="alert"><?= e($error) ?></div><?php endif; ?>

<form method="post" enctype="multipart/form-data" class="form" id="form-cucian" novalidate>
  <label>Nama tipe
    <input type="text" name="nama" value="<?= e($data['nama']) ?>" placeholder="Contoh: Moge atau Karpet Bulu" maxlength="40" required>
  </label>
  <div class="dua-kolom">
    <label>Kategori
      <select name="kategori">
        <?php foreach (['Motor', 'Ambal'] as $k): ?>
          <option value="<?= $k ?>" <?= $data['kategori'] === $k ? 'selected' : '' ?>><?= $k ?></option>
        <?php endforeach; ?>
      </select>
    </label>
    <label>Harga (Rp, per unit untuk motor, per m² untuk ambal)
      <input type="number" name="harga" value="<?= e($data['harga']) ?>" min="0" step="500" required>
    </label>
  </div>
  <label>Foto (JPG, PNG, atau WebP, maksimal 2 MB)
    <?php if ($gambarLama): ?><span class="foto-sekarang"><img src="assets/img/<?= e($gambarLama) ?>" alt="Foto saat ini"> Foto saat ini. Pilih file baru untuk mengganti.</span><?php endif; ?>
    <input type="file" name="gambar" accept="image/jpeg,image/png,image/webp">
  </label>
  <label class="centang">
    <input type="checkbox" name="aktif" value="1" <?= $data['aktif'] ? 'checked' : '' ?>> Tampilkan di beranda dan form cucian
  </label>
  <div class="tombol">
    <button type="submit" class="btn"><?= $id ? 'Simpan perubahan' : 'Simpan tipe' ?></button>
    <a href="tipe.php" class="btn batal">Batal</a>
  </div>
</form>
<?php include 'includes/footer.php'; ?>
