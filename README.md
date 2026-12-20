# Prototype Sistem Informasi Toko Kusumo (PHP + MySQL)
Modul Pencatatan Transaksi Penjualan — Kelompok 9.

**Prototype online:** http://toko-kusumo.infinityfreeapp.com

Login awal: `admin` / `admin123` (ganti setelah deploy).

## Fitur
- Login pengelola dan logout
- Daftar Barang: tambah, ubah, hapus barang dan harga
- Catat Transaksi: pilih barang, total dihitung otomatis oleh server
- Riwayat Transaksi: semua transaksi dari yang terbaru
- Rekap penjualan harian dan bulanan beserta grafik 7 hari terakhir

## Teknologi
PHP 8, MySQL (PDO), HTML/CSS/JavaScript. Tanpa framework.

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

## Jalankan lokal
1. Buat database `toko_kusumo`, lalu import `database.sql`.
2. Salin `config.sample.php` menjadi `config.php`, lalu isi host, nama database, user, dan password.
3. Jalankan `php -S localhost:8000`, lalu buka http://localhost:8000

## Deploy online (InfinityFree)
1. Buat akun hosting di InfinityFree, lalu buat database MySQL.
2. Import `database.sql` lewat phpMyAdmin.
3. Upload semua file ke folder `htdocs/` (kecuali `Dockerfile` dan `README.md`, tidak wajib).
4. Buat `config.php` dari `config.sample.php`, isi dengan kredensial database dari panel hosting.
5. Buka alamat situs di browser.

## Pengujian (sesuai analisis kebutuhan)
| Kode | Cara uji |
|---|---|
| KF-01 | Catat satu transaksi di halaman Transaksi -> cek di Riwayat nama barang, harga, jumlah, waktu tersimpan |
| KF-02 | Halaman Daftar Barang: tambah, ubah, hapus barang |
| KF-03 | Pilih 2+ barang: Pupuk NPK 18.000 x2 + Benih Jagung 65.000 x1 = Rp 101.000 |
| KF-04 | Transaksi yang baru dibuat muncul di Riwayat |
| KF-05 | Rekap harian/bulanan = jumlah seluruh transaksi periode itu |
| KNF-01 | Waktu proses tampil setelah simpan transaksi & di halaman Rekap (target <= 3 detik) |
| KNF-02 | Buka `rekap.php`/`barang.php` tanpa login -> diarahkan ke login. `curl -X POST <url>/barang.php -d "aksi=hapus&id=1"` -> HTTP 403 |
| KNF-03 | Buka dari HP (responsif); minta orang baru mencoba fungsi utama, catat durasinya (target <= 30 menit) |

## Anggota Kelompok 9
• Muhammad Zizou Febkiano (2515061037)
• Christian Jeremy Kusuma (2515061117)
• Farrel Kusumo Abiansyah (2515061074)
• M Aidil Affandy Liwa 	  (2515061077)