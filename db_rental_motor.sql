-- =========================================================
-- DATABASE: db_rental_motor
-- Import file ini lewat phpMyAdmin (tab Impor), atau jalankan
-- lewat tab SQL setelah membuat database baru.
-- =========================================================

CREATE DATABASE IF NOT EXISTS db_rental_motor
    CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;

USE db_rental_motor;

-- ---------------------------------------------------------
-- TABEL: pelanggan
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS pelanggan (
    id_pelanggan INT AUTO_INCREMENT PRIMARY KEY,
    nama         VARCHAR(100) NOT NULL,
    no_hp        VARCHAR(20)  NOT NULL UNIQUE
);

-- ---------------------------------------------------------
-- TABEL: motor (data unit motor)
-- jenis_motor: 'Matic' (Rp 50.000/hari) atau 'Manual' (Rp 75.000/hari)
-- status     : 'Tersedia' atau 'Disewa'
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS motor (
    id_motor    INT AUTO_INCREMENT PRIMARY KEY,
    plat_nomor  VARCHAR(15) NOT NULL UNIQUE,
    merk        VARCHAR(50) NOT NULL,
    jenis_motor ENUM('Matic', 'Manual') NOT NULL,
    status      ENUM('Tersedia', 'Disewa') NOT NULL DEFAULT 'Tersedia'
);

-- ---------------------------------------------------------
-- TABEL: transaksi (transaksi sewa & pengembalian)
-- ---------------------------------------------------------
CREATE TABLE IF NOT EXISTS transaksi (
    id_transaksi    INT AUTO_INCREMENT PRIMARY KEY,
    id_pelanggan    INT NOT NULL,
    id_motor        INT NOT NULL,
    tanggal_sewa    DATE NOT NULL,
    lama_sewa       INT NOT NULL COMMENT 'dalam satuan hari',
    tanggal_kembali DATE NULL,
    total_harga     DECIMAL(12,2) NOT NULL,
    status          ENUM('Disewa', 'Dikembalikan') NOT NULL DEFAULT 'Disewa',
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggan(id_pelanggan),
    FOREIGN KEY (id_motor)     REFERENCES motor(id_motor)
);

-- ---------------------------------------------------------
-- DATA CONTOH (boleh dihapus / disesuaikan)
-- ---------------------------------------------------------
INSERT INTO motor (plat_nomor, merk, jenis_motor, status) VALUES
('L 1234 AB', 'Honda Beat',    'Matic',  'Tersedia'),
('L 5678 CD', 'Yamaha NMAX',   'Matic',  'Tersedia'),
('L 9012 EF', 'Honda Vario',   'Matic',  'Tersedia'),
('L 3456 GH', 'Yamaha Vixion', 'Manual', 'Tersedia'),
('L 7890 IJ', 'Honda CB150R',  'Manual', 'Tersedia');

INSERT INTO pelanggan (nama, no_hp) VALUES
('Budi Santoso', '081234567890'),
('Siti Aminah',  '081298765432');

INSERT INTO transaksi (id_pelanggan, id_motor, tanggal_sewa, lama_sewa, total_harga, status) VALUES
(1, 1, CURDATE() - INTERVAL 2 DAY, 3, 150000, 'Disewa');

-- Tandai motor id 1 sebagai sedang disewa, sesuai transaksi contoh di atas
UPDATE motor SET status = 'Disewa' WHERE id_motor = 1;
