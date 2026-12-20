# Prototype Sistem Informasi Toko Kusumo (PHP + MySQL)
Modul Pencatatan Transaksi Penjualan — Kelompok 9.

**Prototype online:** http://toko-kusumo.infinityfreeapp.com

Login awal: `admin` / `admin123`

## Fitur
- Login pengelola dan logout
- Daftar Barang: tambah, ubah, hapus barang dan harga
- Catat Transaksi: pilih barang, total dihitung otomatis oleh server
- Riwayat Transaksi: semua transaksi dari yang terbaru
- Rekap penjualan harian dan bulanan beserta grafik 7 hari terakhir

## Struktur file
| File | Fungsi |
|---|---|
| `login.php`, `logout.php` | Masuk dan keluar |
| `index.php` | Catat transaksi penjualan |
| `barang.php` | Kelola barang dan harga |
| `riwayat.php` | Riwayat transaksi |
| `rekap.php` | Rekap harian dan bulanan |
| `config.sample.php` | Contoh konfigurasi database (salin menjadi `config.php`) |
| `database.sql` | Struktur tabel dan data awal |
| `style.css`, `foto/` | Tampilan dan foto latar |
| `Dockerfile` | Opsional, untuk deploy berbasis Docker |

## Anggota Kelompok 9
• Muhammad Zizou Febkiano (2515061037)

• Christian Jeremy Kusuma (2515061117)

• Farrel Kusumo Abiansyah (2515061074)

• M Aidil Affandy Liwa 	  (2515061077)
