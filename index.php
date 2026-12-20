<?php require 'config.php'; require_login();
$t0 = microtime(true); $msg = ''; $err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $ids = $_POST['barang_id'] ?? []; $qty = $_POST['jumlah'] ?? [];
  $items = []; $total = 0;
  foreach ($ids as $i => $id) {
    $q = (int)($qty[$i] ?? 0); if (!$id || $q < 1) continue;
    $s = $db->prepare('SELECT * FROM barang WHERE id=?'); $s->execute([$id]); $b = $s->fetch();
    if (!$b) continue;
    $sub = $b['harga'] * $q; $total += $sub; // total dihitung server dari harga di DB
    $items[] = [$b['id'], $b['nama'], $b['harga'], $q, $sub];
  }
  if (!$items) { $err = 'Pilih minimal satu barang dengan jumlah valid.'; }
  else {
    $db->beginTransaction();
    $db->prepare('INSERT INTO transaksi (waktu,total) VALUES (NOW(),?)')->execute([$total]);
    $tid = $db->lastInsertId();
    $ins = $db->prepare('INSERT INTO transaksi_item (transaksi_id,barang_id,nama_barang,harga,jumlah,subtotal) VALUES (?,?,?,?,?,?)');
    foreach ($items as $it) $ins->execute(array_merge([$tid], $it));
    $db->commit();
    $msg = 'Transaksi #'.$tid.' tersimpan. Total: '.rp($total).' (diproses '.number_format(microtime(true)-$t0, 3).' detik)';
  }
}
$barang = $db->query('SELECT * FROM barang ORDER BY nama')->fetchAll();
header_html('Catat Transaksi Penjualan');
echo '<p class="sub">Ketuk barang untuk menambahkannya ke nota, lalu simpan transaksi.</p>';
if ($msg) echo '<div class="ok">'.e($msg).'</div>'; if ($err) echo '<div class="err">'.e($err).'</div>';
?>
<form method="post" class="pos" id="f">
<section class="picker">
  <input type="search" id="cari" placeholder="Cari barang..." aria-label="Cari barang">
  <div class="grid" id="grid"></div>
</section>
<aside class="nota">
  <h3>Nota penjualan</h3>
  <div class="tgl" id="tgl"></div>
  <div id="lines"></div>
  <div class="total">Total <span id="tot">Rp 0</span></div>
  <button id="simpan" disabled>Simpan transaksi</button>
</aside>
</form>
<script>
const B = <?= json_encode($barang) ?>;
const cart = {};
const rp = n => 'Rp ' + n.toLocaleString('id-ID');
const esc = s => String(s).replace(/[&<>"]/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;'}[c]));
const IK = {
 karung:'<path d="M15 12 L18 6 H30 L33 12 C40 18 42 30 38 40 C37 42 35 43 33 43 H15 C13 43 11 42 10 40 C6 30 8 18 15 12Z" fill="@"/><path d="M18 11 H30" stroke="#fff" stroke-width="2.5" stroke-linecap="round"/><rect x="16" y="22" width="16" height="12" rx="2" fill="#fff" opacity=".92"/><path d="M24 24 C18 24 17 29 17 31 C23 31 24 27 24 24Z" fill="@"/>',
 ayam:'<path d="M10 25 Q3 19 5 11 Q12 14 14 23Z" fill="@"/><ellipse cx="22" cy="30" rx="13" ry="11" fill="@"/><circle cx="33" cy="17" r="7" fill="@"/><path d="M30 11 Q32 6 34 10 Q37 7 37 12Z" fill="#e0483f"/><path d="M39 17 L45 19 L39 22Z" fill="#e8b631"/><circle cx="35" cy="16" r="1.6" fill="#fff"/><path d="M15 30 Q22 37 29 30 Q22 27 15 30Z" fill="#fff" opacity=".4"/><path d="M20 40 V46 M26 40 V46" stroke="#e8b631" stroke-width="2.5" stroke-linecap="round"/>',
 botol:'<rect x="19" y="4" width="10" height="7" rx="2" fill="#17261d"/><rect x="20" y="11" width="8" height="7" fill="@"/><rect x="13" y="18" width="22" height="26" rx="5" fill="@"/><rect x="13" y="26" width="22" height="11" fill="#fff" opacity=".92"/><path d="M24 28 C20 32 20 35 24 35 C28 35 28 32 24 28Z" fill="@"/>',
 tunas:'<ellipse cx="24" cy="41" rx="16" ry="5" fill="#8b6b4a"/><path d="M24 41 V20" stroke="#2f7a52" stroke-width="3" stroke-linecap="round"/><path d="M24 28 C14 28 9 20 10 11 C20 11 25 18 24 28Z" fill="@"/><path d="M24 22 C32 22 38 16 37 7 C29 7 23 13 24 22Z" fill="#3d9a62"/>',
 keranjang:'<path d="M14 21 C14 7 34 7 34 21" stroke="@" stroke-width="3.5" fill="none" stroke-linecap="round"/><path d="M6 21 H42 L37 43 H11Z" fill="@"/><path d="M17 27 V38 M24 27 V38 M31 27 V38" stroke="#fff" stroke-width="2" opacity=".6" stroke-linecap="round"/>'
};
function jenis(n) {
  n = n.toLowerCase();
  if (/pakan|ayam|bebek|ternak|dedak|konsentrat/.test(n)) return ['ayam', '#c98a1b'];
  if (/pupuk|urea|npk|kompos/.test(n)) return ['karung', '#2f7a52'];
  if (/obat|racun|pestisida|herbisida|insektisida|vitamin/.test(n)) return ['botol', '#3b6ea5'];
  if (/benih|bibit|biji|jagung|padi/.test(n)) return ['tunas', '#8a4f9e'];
  return ['keranjang', '#2d8a8a'];
}
function gambar(n) { const [k, c] = jenis(n); return `<svg viewBox="0 0 48 48" width="40" height="40" aria-hidden="true">${IK[k].replace(/@/g, c)}</svg>`; }
const $ = id => document.getElementById(id);
function grid(q) {
  const list = B.filter(b => b.nama.toLowerCase().includes((q || '').toLowerCase()));
  $('grid').innerHTML = list.map(b => `<button type="button" class="tile" data-id="${b.id}"><div class="ik" style="background:${jenis(b.nama)[1]}22">${gambar(b.nama)}</div><span>${esc(b.nama)}</span><b>${rp(+b.harga)}</b></button>`).join('')
    || '<p class="kosong">Barang tidak ditemukan. Tambahkan di menu Daftar Barang.</p>';
}
function nota() {
  const ids = Object.keys(cart); let total = 0;
  $('lines').innerHTML = ids.length ? ids.map(id => {
    const b = B.find(x => x.id == id), q = cart[id], sub = b.harga * q; total += sub;
    return `<div class="ln"><div class="nm">${esc(b.nama)}<small>${rp(+b.harga)} &times; ${q}</small></div>
      <div class="qty"><button type="button" data-a="-" data-id="${id}" aria-label="Kurangi">&minus;</button><span>${q}</span><button type="button" data-a="+" data-id="${id}" aria-label="Tambah">+</button></div>
      <div class="sb">${rp(sub)}</div>
      <input type="hidden" name="barang_id[]" value="${id}"><input type="hidden" name="jumlah[]" value="${q}"></div>`;
  }).join('') : '<p class="kosong">Belum ada barang. Ketuk barang di daftar untuk menambahkannya ke nota.</p>';
  $('tot').textContent = rp(total);
  $('simpan').disabled = !ids.length;
}
$('grid').addEventListener('click', e => {
  const t = e.target.closest('.tile'); if (!t) return;
  cart[t.dataset.id] = (cart[t.dataset.id] || 0) + 1; nota();
});
$('lines').addEventListener('click', e => {
  const b = e.target.closest('button[data-a]'); if (!b) return;
  const id = b.dataset.id; cart[id] += b.dataset.a === '+' ? 1 : -1;
  if (cart[id] < 1) delete cart[id]; nota();
});
$('cari').addEventListener('input', e => grid(e.target.value));
$('tgl').textContent = new Date().toLocaleDateString('id-ID', {weekday:'long', day:'numeric', month:'long', year:'numeric'});
grid(''); nota();
</script>
<?php footer_html();
