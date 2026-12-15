<?php
$judul = 'Masuk Admin';
include 'includes/header.php';

if (!empty($_SESSION['admin'])) { header('Location: data.php'); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
    $stmt->execute([trim($_POST['username'] ?? '')]);
    $a = $stmt->fetch();
    if ($a && password_verify($_POST['password'] ?? '', $a['password'])) {
        session_regenerate_id(true);
        $_SESSION['admin'] = $a['username'];
        header('Location: data.php');
        exit;
    }
    $error = 'Username atau password salah.';
}
?>
<h1>Masuk admin</h1>
<?php if ($error): ?><div class="notif galat" role="alert"><?= e($error) ?></div><?php endif; ?>
<form method="post" class="form kecil-form">
  <label>Username
    <input type="text" name="username" autocomplete="username" required autofocus>
  </label>
  <label>Password
    <input type="password" name="password" autocomplete="current-password" required>
  </label>
  <button type="submit" class="btn">Masuk</button>
</form>
<?php include 'includes/footer.php'; ?>
