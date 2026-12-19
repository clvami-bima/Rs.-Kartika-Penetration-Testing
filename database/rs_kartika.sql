-- RS. Kartika - struktur dan data awal (MariaDB / MySQL)
-- Import: mysql -u root -p < rs_kartika.sql
CREATE DATABASE IF NOT EXISTS rs_kartika CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE rs_kartika;

DROP TABLE IF EXISTS hasil_lab, rekam_medis, kunjungan, poli, pasien, users;

CREATE TABLE users (
  id INT AUTO_INCREMENT PRIMARY KEY,
  username VARCHAR(50) NOT NULL UNIQUE,
  password CHAR(32) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  email VARCHAR(100),
  peran ENUM('admin','dokter','perawat','pasien') NOT NULL DEFAULT 'pasien',
  dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE pasien (
  id INT AUTO_INCREMENT PRIMARY KEY,
  no_rm VARCHAR(20) NOT NULL,
  nama VARCHAR(100) NOT NULL,
  nik VARCHAR(16),
  tgl_lahir DATE,
  alamat TEXT,
  telepon VARCHAR(20),
  gol_darah VARCHAR(3),
  alergi VARCHAR(100)
) ENGINE=InnoDB;

CREATE TABLE poli (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nama VARCHAR(60) NOT NULL
) ENGINE=InnoDB;

CREATE TABLE kunjungan (
  id INT AUTO_INCREMENT PRIMARY KEY,
  user_id INT NOT NULL,
  poli_id INT NOT NULL,
  tanggal DATE NOT NULL,
  keluhan TEXT,
  status VARCHAR(20) DEFAULT 'menunggu',
  dibuat TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

CREATE TABLE rekam_medis (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pasien_id INT NOT NULL,
  tanggal DATE NOT NULL,
  diagnosa VARCHAR(200),
  tindakan VARCHAR(200),
  dokter VARCHAR(100)
) ENGINE=InnoDB;

CREATE TABLE hasil_lab (
  id INT AUTO_INCREMENT PRIMARY KEY,
  pasien_id INT NOT NULL,
  nama_berkas VARCHAR(255) NOT NULL,
  waktu TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;












