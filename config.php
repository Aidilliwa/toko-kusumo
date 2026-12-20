<?php
session_start();
$db = new PDO(
  'mysql:host=sql210.infinityfree.com;dbname=if0_43742979_tokokusumo;charset=utf8mb4',
  'if0_43742979', 'tokokusumo123',
  [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
);
date_default_timezone_set('Asia/Jakarta');
$db->exec("SET time_zone = '+07:00'");
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rp($n) { return 'Rp ' . number_format((int)$n, 0, ',', '.'); }
// KNF-02: semua halaman data wajib login
function require_login() {
  if (empty($_SESSION['uid'])) {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') { http_response_code(403); exit('Ditolak: harus login'); }
    header('Location: login.php'); exit;
  }
}
function header_html($title) {
  $cur = basename($_SERVER['PHP_SELF']);
  $m = ['index.php'=>'Transaksi','barang.php'=>'Daftar Barang','riwayat.php'=>'Riwayat','rekap.php'=>'Rekap'];
  echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>'.e($title).' - Toko Kusumo</title><link rel="icon" type="image/svg+xml" href="favicon.svg"><link rel="icon" href="favicon.ico" sizes="any"><link rel="apple-touch-icon" href="apple-touch-icon.png"><link rel="stylesheet" href="style.css"></head><body><nav><b>Toko Kusumo</b>';
  foreach ($m as $f => $l) echo '<a href="'.$f.'"'.($f===$cur?' class="on"':'').'>'.$l.'</a>';
  echo '<a href="logout.php" class="out">Keluar ('.e($_SESSION['user'] ?? '').')</a></nav><main><h1>'.e($title).'</h1>';
}
function footer_html() { echo '</main></body></html>'; }