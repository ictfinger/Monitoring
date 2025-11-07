-- Tabel Users
CREATE TABLE IF NOT EXISTS users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  no VARCHAR(20), -- tambahkan kolom nomor jika ingin menyimpan nomor unik sendiri
  username VARCHAR(50) NOT NULL UNIQUE,
  password VARCHAR(255) NOT NULL,
  role ENUM('admin', 'petugas', 'warga') NOT NULL
);

-- Tambahkan akun awal
INSERT INTO users (no, username, password, role) VALUES
('U001', 'admin', MD5('admin123'), 'admin'),
('U002', 'petugas', MD5('petugas123'), 'petugas');

-- Tabel Warga
CREATE TABLE IF NOT EXISTS warga (
  id INT AUTO_INCREMENT PRIMARY KEY,
  no VARCHAR(20), -- misal "W001", "W002"
  user_id INT, -- relasi ke tabel users
  nama_lengkap VARCHAR(100),
  nik VARCHAR(20),
  alamat TEXT,
  jumlah_tanggungan INT,
  FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

-- Tabel Penyaluran
CREATE TABLE IF NOT EXISTS penyaluran (
  id INT AUTO_INCREMENT PRIMARY KEY,
  no VARCHAR(20), -- misal "P001", "P002"
  warga_id INT, -- relasi ke warga
  nik VARCHAR(20),
  jenis_bantuan VARCHAR(100),
  tanggal_penyaluran DATE,
  FOREIGN KEY (warga_id) REFERENCES warga(id) ON DELETE CASCADE
);

-- Tabel Referensi Data Warga (berasal dari file Excel)
CREATE TABLE IF NOT EXISTS data_referensi_warga (
  id INT AUTO_INCREMENT PRIMARY KEY,
  no VARCHAR(20) NOT NULL, -- dari file Excel
  nama_lengkap VARCHAR(100) NOT NULL,
  nik VARCHAR(20) NOT NULL,
  alamat TEXT NOT NULL,
  jumlah_tanggungan INT NOT NULL
);