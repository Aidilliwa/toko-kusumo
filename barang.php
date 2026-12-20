<?php require 'config.php'; require_login();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $a = $_POST['aksi'] ?? ''; $nama = trim($_POST['nama'] ?? ''); $harga = (int)($_POST['harga'] ?? 0);
  if ($a === 'tambah' && $nama !== '' && $harga > 0) $db->prepare('INSERT INTO barang (nama,harga) VALUES (?,?)')->execute([$nama,$harga]);
  if ($a === 'ubah' && $nama !== '' && $harga > 0) $db->prepare('UPDATE barang SET nama=?,harga=? WHERE id=?')->execute([$nama,$harga,(int)$_POST['id']]);
  if ($a === 'hapus') $db->prepare('DELETE FROM barang WHERE id=?')->execute([(int)$_POST['id']]);
  header('Location: barang.php'); exit;
}
$rows = $db->query('SELECT * FROM barang ORDER BY nama')->fetchAll();
header_html('Daftar Barang & Harga'); echo '<p class="sub">Atur nama dan harga barang yang dijual di toko.</p>'; ?>
<div class="card"><form method="post" class="row"><input type="hidden" name="aksi" value="tambah">
<input name="nama" placeholder="Nama barang" required><input type="number" name="harga" placeholder="Harga (Rp)" min="1" required><button>Tambah</button></form></div>
<div class="card"><table><tr><th>Nama</th><th>Harga</th><th>Aksi</th></tr>
<?php foreach ($rows as $r): ?><tr><form method="post"><input type="hidden" name="id" value="<?= $r['id'] ?>">
<td><input name="nama" value="<?= e($r['nama']) ?>"></td><td><input type="number" name="harga" value="<?= $r['harga'] ?>" min="1" style="width:110px"></td>
<td class="row"><button name="aksi" value="ubah">Simpan</button><button name="aksi" value="hapus" class="d" onclick="return confirm('Hapus barang ini?')">Hapus</button></td></form></tr>
<?php endforeach; ?></table></div>
<?php footer_html();
