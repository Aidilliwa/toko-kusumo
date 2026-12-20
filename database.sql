-- Toko Kusumo - skema MySQL/MariaDB
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL
);
CREATE TABLE IF NOT EXISTS barang (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  harga INT NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
CREATE TABLE IF NOT EXISTS transaksi (
  id INT AUTO_INCREMENT PRIMARY KEY,
  waktu DATETIME NOT NULL,
  total INT NOT NULL
);
CREATE TABLE IF NOT EXISTS transaksi_item (
  id INT AUTO_INCREMENT PRIMARY KEY,
  transaksi_id INT NOT NULL,
  barang_id INT NULL,
  nama_barang VARCHAR(100) NOT NULL,
  harga INT NOT NULL,
  jumlah INT NOT NULL,
  subtotal INT NOT NULL,
  FOREIGN KEY (transaksi_id) REFERENCES transaksi(id) ON DELETE CASCADE
);
-- Akun awal: admin / admin123 (ganti setelah deploy)
INSERT INTO users (username, password_hash) VALUES ('admin', '$2y$10$afnr.4DHB52IUC7mfMlaG.eLawFPbx/HWaBUas6.LZxl8vCiYdbRe');
INSERT INTO barang (nama, harga) VALUES
 ('Pupuk Urea 50kg', 280000), ('Pupuk NPK 1kg', 18000), ('Pakan Ayam Pedaging 50kg', 420000),
 ('Obat Hama Tanaman 100ml', 35000), ('Benih Jagung 1kg', 65000);
