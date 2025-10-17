-- =====================================================
-- DATABASE: toko_rahmadanix
-- Aplikasi Penjualan Helm - PHP Version
-- Tema: Merah & Hitam Minimalis Modern (Identik dengan React)
-- =====================================================

CREATE DATABASE IF NOT EXISTS toko_rahmadanix;
USE toko_rahmadanix;

-- =====================================================
-- TABEL 1: barang
-- =====================================================

CREATE TABLE IF NOT EXISTS barang (
    id_barang INT(11) NOT NULL AUTO_INCREMENT,
    nama_barang VARCHAR(100) NOT NULL,
    harga DECIMAL(10,2) NOT NULL,
    stok INT(11) NOT NULL DEFAULT 0,
    PRIMARY KEY (id_barang),
    CHECK (stok >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data sample (sama dengan React version)
INSERT INTO barang (nama_barang, harga, stok) VALUES
('HELM FULL FACE KYT', 750000, 15),
('HELM HALF FACE INK', 350000, 25),
('HELM RETRO BOGO', 450000, 10),
('HELM CROSS NHK', 850000, 8);

-- =====================================================
-- TABEL 2: pembeli
-- =====================================================

CREATE TABLE IF NOT EXISTS pembeli (
    id_pembeli INT(11) NOT NULL AUTO_INCREMENT,
    nama_pembeli VARCHAR(100) NOT NULL,
    alamat TEXT NOT NULL,
    PRIMARY KEY (id_pembeli)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data sample (sama dengan React version)
INSERT INTO pembeli (nama_pembeli, alamat) VALUES
('Ahmad Rizki', 'Jl. Merdeka No. 12, Jakarta'),
('Siti Nurhaliza', 'Jl. Sudirman No. 45, Bandung'),
('Budi Santoso', 'Jl. Gatot Subroto No. 88, Surabaya');

-- =====================================================
-- TABEL 3: transaksi
-- =====================================================

CREATE TABLE IF NOT EXISTS transaksi (
    id_transaksi INT(11) NOT NULL AUTO_INCREMENT,
    id_pembeli INT(11) NOT NULL,
    id_barang INT(11) NOT NULL,
    jumlah INT(11) NOT NULL,
    total_harga DECIMAL(10,2) NOT NULL,
    tanggal DATE NOT NULL,
    PRIMARY KEY (id_transaksi),
    FOREIGN KEY (id_pembeli) REFERENCES pembeli(id_pembeli) ON DELETE CASCADE,
    FOREIGN KEY (id_barang) REFERENCES barang(id_barang) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Data sample (sama dengan React version)
INSERT INTO transaksi (id_pembeli, id_barang, jumlah, total_harga, tanggal) VALUES
(1, 1, 2, 1500000, '2025-10-01'),
(2, 2, 1, 350000, '2025-10-05'),
(3, 3, 3, 1350000, '2025-10-10');

-- Update stok sesuai transaksi
UPDATE barang SET stok = stok - 2 WHERE id_barang = 1;
UPDATE barang SET stok = stok - 1 WHERE id_barang = 2;
UPDATE barang SET stok = stok - 3 WHERE id_barang = 3;

-- =====================================================
-- TRIGGER: Uppercase nama_barang otomatis
-- =====================================================

DELIMITER $$

CREATE TRIGGER before_insert_barang
BEFORE INSERT ON barang
FOR EACH ROW
BEGIN
    SET NEW.nama_barang = UPPER(NEW.nama_barang);
END$$

CREATE TRIGGER before_update_barang
BEFORE UPDATE ON barang
FOR EACH ROW
BEGIN
    SET NEW.nama_barang = UPPER(NEW.nama_barang);
END$$

DELIMITER ;

-- =====================================================
-- INDEX untuk Performance
-- =====================================================

CREATE INDEX idx_tanggal ON transaksi(tanggal);
CREATE INDEX idx_nama_pembeli ON pembeli(nama_pembeli);
