CREATE DATABASE IF NOT EXISTS db_parkir;
USE db_parkir;

SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS parkir;
DROP TABLE IF EXISTS kendaraan;
DROP TABLE IF EXISTS pemilik;
DROP TABLE IF EXISTS admin;

SET FOREIGN_KEY_CHECKS = 1;

-- ===========================
-- TABEL ADMIN
-- ===========================

CREATE TABLE admin(
    id_admin INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

INSERT INTO admin(username,password)
VALUES
('admin','admin123');

-- ===========================
-- TABEL MAHASISWA
-- ===========================

CREATE TABLE mahasiswa(
    id_mahasiswa INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL
);

INSERT INTO mahasiswa(username,password)
VALUES
('24781122','13012006');


-- ===========================
-- TABEL PEMILIK
-- ===========================

CREATE TABLE pemilik(
    id_pemilik INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    no_hp VARCHAR(20)
);

INSERT INTO pemilik(nama,no_hp)
VALUES
('Budi Santoso','081234567890'),
('Andi Saputra','081234567891');

-- ===========================
-- TABEL KENDARAAN
-- ===========================

CREATE TABLE kendaraan(
    id_kendaraan INT AUTO_INCREMENT PRIMARY KEY,
    id_pemilik INT NOT NULL,
    plat_nomor VARCHAR(20) NOT NULL UNIQUE,
    jenis ENUM('Motor','Mobil') NOT NULL,

    CONSTRAINT fk_pemilik
    FOREIGN KEY(id_pemilik)
    REFERENCES pemilik(id_pemilik)
);

INSERT INTO kendaraan(id_pemilik,plat_nomor,jenis)
VALUES
(1,'BE1234AA','Motor'),
(2,'BE4567BB','Mobil');

-- ===========================
-- TABEL PARKIR
-- ===========================

CREATE TABLE parkir(
    id_parkir INT AUTO_INCREMENT PRIMARY KEY,
    id_kendaraan INT NOT NULL,
    tanggal DATE,
    jam_masuk TIME,
    jam_keluar TIME,
    status ENUM('Masuk','Keluar') DEFAULT 'Masuk',

    CONSTRAINT fk_kendaraan
    FOREIGN KEY(id_kendaraan)
    REFERENCES kendaraan(id_kendaraan)
);

INSERT INTO parkir
(id_kendaraan,tanggal,jam_masuk,jam_keluar,status)
VALUES
(1,CURDATE(),'08:00:00',NULL,'Masuk'),
(2,CURDATE(),'09:00:00','12:30:00','Keluar');