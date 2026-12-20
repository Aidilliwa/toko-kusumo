<?php require 'config.php'; require_login();
$t0 = microtime(true);
$harian = $db->query('SELECT DATE(waktu) tgl, COUNT(*) n, SUM(total) total FROM transaksi GROUP BY DATE(waktu) ORDER BY tgl DESC LIMIT 31')->fetchAll();
$bulanan = $db->query('SELECT DATE_FORMAT(waktu,"%Y-%m") bln, COUNT(*) n, SUM(total) total FROM transaksi GROUP BY bln ORDER BY bln DESC LIMIT 12')->fetchAll();
$hari = array_filter($harian, fn($r) => $r['tgl'] === date('Y-m-d')); $hari = $hari ? array_values($hari)[0] : ['n'=>0,'total'=>0];
$bln = array_filter($bulanan, fn($r) => $r['bln'] === date('Y-m')); $bln = $bln ? array_values($bln)[0] : ['n'=>0,'total'=>0];
header_html('Rekap Penjualan'); echo '<p class="sub">Ringkasan penjualan per hari dan per bulan.</p>'; ?>
<div class="stats">
<div class="stat"><small>Penjualan hari ini</small><strong><?= rp($hari['total']) ?></strong><small><?= (int)$hari['n'] ?> transaksi</small></div>
<div class="stat"><small>Penjualan bulan ini</small><strong><?= rp($bln['total']) ?></strong><small><?= (int)$bln['n'] ?> transaksi</small></div>
</div>
<?php
$hn = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu']; $map = [];
foreach ($harian as $x) $map[$x['tgl']] = (int)$x['total'];
$days = []; $max = 1;
for ($i = 6; $i >= 0; $i--) { $d = date('Y-m-d', strtotime("-$i day")); $v = $map[$d] ?? 0; $days[] = [$d, $v]; $max = max($max, $v); }
?>
<div class="card"><h3>Penjualan 7 hari terakhir</h3><div class="bars">
<?php foreach ($days as [$d, $v]): ?><div class="bar<?= $d === date('Y-m-d') ? ' today' : '' ?>"><div class="val"><?= $v ? rp($v) : '' ?></div><div class="plot"><div class="col" style="height:<?= max(3, round($v / $max * 100)) ?>%"></div></div><div class="lbl"><?= $hn[date('w', strtotime($d))] ?><small><?= date('j', strtotime($d)) ?></small></div></div><?php endforeach; ?>
</div></div>
<div class="card"><h3>Rekap Harian</h3><table><tr><th>Tanggal</th><th>Jumlah Transaksi</th><th>Total</th></tr>
<?php foreach ($harian as $r) echo '<tr><td>'.e($r['tgl']).'</td><td>'.$r['n'].'</td><td>'.rp($r['total']).'</td></tr>'; if (!$harian) echo '<tr><td colspan="3" class="kosong">Belum ada penjualan. Catat transaksi pertama di menu Transaksi.</td></tr>'; ?></table></div>
<div class="card"><h3>Rekap Bulanan</h3><table><tr><th>Bulan</th><th>Jumlah Transaksi</th><th>Total</th></tr>
<?php foreach ($bulanan as $r) echo '<tr><td>'.e($r['bln']).'</td><td>'.$r['n'].'</td><td>'.rp($r['total']).'</td></tr>'; if (!$bulanan) echo '<tr><td colspan="3" class="kosong">Belum ada penjualan bulan ini.</td></tr>'; ?></table></div>
<p><small>Rekap dibuat dalam <?= number_format(microtime(true)-$t0, 3) ?> detik (target KNF-01: maksimal 3 detik).</small></p>
<?php footer_html();
