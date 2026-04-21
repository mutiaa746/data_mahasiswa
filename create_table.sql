-- create_table.sql
-- Gunakan phpMyAdmin atau mysql CLI untuk mengimpor file ini

CREATE DATABASE IF NOT EXISTS db_mahasiswa CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE db_mahasiswa;

CREATE TABLE IF NOT EXISTS mahasiswa (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(255) NOT NULL,
  nim VARCHAR(50) NOT NULL,
  prodi VARCHAR(255) NOT NULL,
  created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- contoh data
INSERT INTO mahasiswa (nama,nim,prodi) VALUES
('Andi Saputra','123456','Teknik Informatika'),
('Siti Aminah','654321','Sistem Informasi');
