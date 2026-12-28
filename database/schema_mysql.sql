-- =====================================================================
-- Skema Database MySQL: Sistem Big Data Barang PT ABC
-- Kategori: Elektronik, Pecah Belah, ATK
-- =====================================================================

-- Jika menjalankan di XAMPP lokal, Anda bisa membuat database terlebih dahulu:
-- CREATE DATABASE IF NOT EXISTS pt_abc_bigdata CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
-- USE pt_abc_bigdata;

DROP TABLE IF EXISTS barang;

CREATE TABLE barang (
    id INT UNSIGNED NOT NULL AUTO_INCREMENT,
    kode_barang VARCHAR(25) NOT NULL,
    nama_barang VARCHAR(150) NOT NULL,
    kategori ENUM('Elektronik', 'Pecah Belah', 'ATK') NOT NULL,
    stok INT UNSIGNED NOT NULL DEFAULT 0,
    satuan VARCHAR(30) NOT NULL DEFAULT 'Unit',
    harga BIGINT UNSIGNED NOT NULL DEFAULT 0,
    lokasi_gudang VARCHAR(60) NOT NULL DEFAULT 'Gudang A - Rak 01',
    keterangan VARCHAR(255) DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_barang_kode (kode_barang),
    KEY idx_barang_kategori (kategori),
    KEY idx_barang_nama (nama_barang),
    KEY idx_barang_gudang (lokasi_gudang)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
