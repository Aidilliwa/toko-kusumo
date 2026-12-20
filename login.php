<?php require 'config.php';
$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $s = $db->prepare('SELECT * FROM users WHERE username=?'); $s->execute([$_POST['username'] ?? '']);
  $u = $s->fetch();
  if ($u && password_verify($_POST['password'] ?? '', $u['password_hash'])) {
    session_regenerate_id(true); $_SESSION['uid'] = $u['id']; $_SESSION['user'] = $u['username'];
    header('Location: index.php'); exit;
  }
  $err = 'Username atau password salah. Periksa lagi lalu coba masuk.';
}
?><!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Masuk - Toko Kusumo</title><link rel="stylesheet" href="style.css"></head>
<body><div class="login">
<div class="side"><h2>Toko Kusumo</h2><p>Catat penjualan pupuk, pakan, dan kebutuhan tani tanpa buku catatan.</p></div>
<div class="form"><form method="post"><h1>Masuk pengelola</h1>
<?php if ($err) echo '<div class="err">'.e($err).'</div>'; ?>
<label for="u">Username</label><input id="u" name="username" autocomplete="username" required autofocus>
<label for="p">Password</label><input id="p" type="password" name="password" autocomplete="current-password" required>
<button>Masuk</button></form></div></div></body></html>
