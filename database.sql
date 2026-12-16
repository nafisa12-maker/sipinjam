-- Database SiPinjam
CREATE DATABASE IF NOT EXISTS db_sipinjam;
USE db_sipinjam;

DROP TABLE IF EXISTS peminjaman;
DROP TABLE IF EXISTS alat;

CREATE TABLE alat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    kode VARCHAR(10) NOT NULL,
    nama VARCHAR(100) NOT NULL,
    kategori VARCHAR(50),
    stok INT DEFAULT 0,
    kondisi VARCHAR(20) DEFAULT 'Baik'
);

CREATE TABLE peminjaman (
    id INT AUTO_INCREMENT PRIMARY KEY,
    id_alat INT NOT NULL,
    nama_peminjam VARCHAR(100) NOT NULL,
    nim VARCHAR(20) NOT NULL,
    tgl_pinjam DATE NOT NULL,
    tgl_batas DATE NOT NULL,
    tgl_kembali DATE NULL,
    denda INT DEFAULT 0,
    status VARCHAR(20) DEFAULT 'dipinjam'
);

INSERT INTO alat (kode, nama, kategori, stok, kondisi) VALUES
('LPT01', 'Laptop Asus VivoBook', 'Komputer', 4, 'Baik'),
('LPT02', 'Laptop Lenovo ThinkPad', 'Komputer', 3, 'Baik'),
('MCU01', 'Arduino Uno R3', 'Mikrokontroler', 12, 'Baik'),
('MCU02', 'ESP32 DevKit V1', 'Mikrokontroler', 10, 'Baik'),
('MCU03', 'Raspberry Pi 4 Model B', 'Mikrokontroler', 5, 'Baik'),
('UKR01', 'Multimeter Digital', 'Alat Ukur', 8, 'Baik'),
('UKR02', 'Osiloskop Digital', 'Alat Ukur', 2, 'Rusak Ringan'),
('JRG01', 'LAN Tester', 'Jaringan', 6, 'Baik'),
('JRG02', 'Tang Crimping RJ45', 'Jaringan', 6, 'Baik'),
('PRK01', 'Solder Listrik 40W', 'Perkakas', 10, 'Baik'),
('PRK02', 'Breadboard 830 Titik', 'Perkakas', 20, 'Baik'),
('PRS01', 'Proyektor Epson', 'Presentasi', 2, 'Baik');

INSERT INTO peminjaman (id_alat, nama_peminjam, nim, tgl_pinjam, tgl_batas, tgl_kembali, denda, status) VALUES
(3, 'Dina Simanjuntak', '2305411001', '2026-06-02', '2026-06-05', '2026-06-05', 2000, 'dikembalikan'),
(1, 'Rahmat Hidayat', '2305411014', '2026-06-10', '2026-06-17', '2026-06-16', 0, 'dikembalikan'),
(6, 'Putri Nasution', '2305411022', '2026-06-18', '2026-06-19', '2026-06-22', 8000, 'dikembalikan'),
(4, 'Yohana Sitorus', '2305411031', '2026-07-01', '2026-07-08', '2026-07-07', 0, 'dikembalikan'),
(9, 'Fajar Lubis', '2305411009', '2026-07-14', '2026-07-17', '2026-07-17', 2000, 'dikembalikan'),
(12, 'Siti Aisyah', '2305411040', '2026-07-21', '2026-07-22', '2026-07-22', 2000, 'dikembalikan'),
(5, 'Kevin Tambunan', '2305411027', '2026-08-04', '2026-08-11', '2026-08-10', 0, 'dikembalikan'),
(2, 'Rina Harahap', '2305411018', '2026-08-12', '2026-08-15', '2026-08-18', 8000, 'dikembalikan'),
(3, 'Andreas Pardede', '2305411005', '2026-08-25', '2026-09-01', '2026-08-30', 0, 'dikembalikan'),
(4, 'Nurul Fadillah', '2305411036', '2026-09-01', '2026-09-08', NULL, 0, 'dipinjam'),
(6, 'Budi Santoso', '2305411011', '2026-09-07', '2026-09-10', NULL, 0, 'dipinjam'),
(1, 'Maria Situmorang', '2305411025', '2026-09-09', '2026-09-16', NULL, 0, 'dipinjam');
