CREATE DATABASE IF NOT EXISTS umkm_website;
USE umkm_website;

CREATE TABLE IF NOT EXISTS admins (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(100) NOT NULL,
  username VARCHAR(100) NOT NULL UNIQUE,
  password VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS categories (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_kategori VARCHAR(100) NOT NULL
);

CREATE TABLE IF NOT EXISTS products (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama_produk VARCHAR(150) NOT NULL,
  harga DECIMAL(12,2) NOT NULL,
  deskripsi TEXT NOT NULL,
  foto VARCHAR(255) DEFAULT NULL,
  kategori_id INT DEFAULT NULL,
  sales_phone VARCHAR(25) DEFAULT NULL,
  is_top TINYINT(1) DEFAULT 0,
  is_discount TINYINT(1) DEFAULT 0,
  created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (kategori_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS sales (
  id INT AUTO_INCREMENT PRIMARY KEY,
  product_id INT NOT NULL,
  nama_pembeli VARCHAR(100) NOT NULL,
  nomor_whatsapp VARCHAR(25) NOT NULL,
  tanggal DATETIME DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS settings (
  id INT AUTO_INCREMENT PRIMARY KEY,
  primary_color VARCHAR(20) NOT NULL,
  secondary_color VARCHAR(20) NOT NULL,
  tertiary_color VARCHAR(20) NOT NULL,
  whatsapp_admin VARCHAR(25) DEFAULT NULL,
  logo VARCHAR(255) DEFAULT NULL,
  banner VARCHAR(255) DEFAULT NULL
);

INSERT INTO admins (nama, username, password)
SELECT 'Super Admin', 'admin', 'admin123'
WHERE NOT EXISTS (SELECT 1 FROM admins WHERE username='admin');

INSERT INTO categories (nama_kategori)
SELECT 'Makanan Berat' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE nama_kategori='Makanan Berat');
INSERT INTO categories (nama_kategori)
SELECT 'Snack' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE nama_kategori='Snack');
INSERT INTO categories (nama_kategori)
SELECT 'Minuman' WHERE NOT EXISTS (SELECT 1 FROM categories WHERE nama_kategori='Minuman');

INSERT INTO settings (primary_color, secondary_color, tertiary_color, whatsapp_admin, logo, banner)
SELECT '#dc3545', '#212529', '#f8f9fa', '6281234567890', 'assets/images/default-logo.svg', 'assets/images/default-banner.svg'
WHERE NOT EXISTS (SELECT 1 FROM settings);
