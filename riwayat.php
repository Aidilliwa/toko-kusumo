<?php require 'config.php'; require_login();
$rows = $db->query('SELECT t.*, GROUP_CONCAT(CONCAT(i.nama_barang," ×",i.jumlah) SEPARATOR "||") AS isi FROM transaksi t LEFT JOIN transaksi_item i ON i.transaksi_id=t.id GROUP BY t.id ORDER BY t.waktu DESC LIMIT 200')->fetchAll();
header_html('Riwayat Transaksi'); echo '<p class="sub">Semua transaksi penjualan, dari yang paling baru.</p>'; ?>
<div class="card"><table><tr><th>Nomor</th><th>Waktu</th><th>Barang</th><th>Total</th></tr>
<?php foreach ($rows as $r) { $chips = ''; foreach (explode('||', (string)$r['isi']) as $c) $chips .= '<span class="chip">'.e($c).'</span>'; echo '<tr><td>'.$r['id'].'</td><td>'.e($r['waktu']).'</td><td>'.$chips.'</td><td><b>'.rp($r['total']).'</b></td></tr>'; }
if (!$rows) echo '<tr><td colspan="4" class="kosong">Belum ada transaksi. Transaksi yang disimpan akan muncul di sini.</td></tr>'; ?></table></div>
<?php footer_html();
