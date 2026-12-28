<?php
/**
 * Konfigurasi Database - Sistem Big Data Barang PT ABC
 *
 * PANDUAN HOSTING GRATIS (InfinityFree / Alwaysdata / XAMPP):
 * 1. Untuk XAMPP lokal: biarkan default (host: 127.0.0.1, user: root, pass: '')
 *    atau biarkan DB_DRIVER = 'auto' agar otomatis memakai SQLite jika MySQL belum aktif.
 * 2. Untuk Hosting Gratis (InfinityFree / Alwaysdata):
 *    Ubah DB_DRIVER menjadi 'mysql' dan isi DB_HOST, DB_NAME, DB_USER, DB_PASS
 *    sesuai informasi MySQL dari panel hosting Anda.
 */

define('APP_NAME', 'Sistem Big Data Barang PT ABC');
define('APP_VERSION', '1.0.0');

// Pilihan driver: 'auto' (coba MySQL dulu, fallback SQLite lokal), 'mysql', atau 'sqlite'
define('DB_DRIVER', getenv('DB_DRIVER') ?: 'auto');

// Konfigurasi MySQL (XAMPP / InfinityFree / Alwaysdata)
define('DB_HOST', getenv('DB_HOST') ?: '127.0.0.1');
define('DB_PORT', getenv('DB_PORT') ?: '3306');
define('DB_NAME', getenv('DB_NAME') ?: 'pt_abc_bigdata');
define('DB_USER', getenv('DB_USER') ?: 'root');
define('DB_PASS', getenv('DB_PASS') !== false ? getenv('DB_PASS') : '');
define('DB_CHARSET', 'utf8mb4');

// Lokasi file database SQLite untuk mode lokal / fallback
define('SQLITE_PATH', dirname(__DIR__) . DIRECTORY_SEPARATOR . 'database' . DIRECTORY_SEPARATOR . 'pt_abc.sqlite');

// Daftar kategori resmi barang PT ABC
define('KATEGORI_LIST', ['Elektronik', 'Pecah Belah', 'ATK']);

// Daftar satuan barang
define('SATUAN_LIST', ['Unit', 'Pcs', 'Set', 'Box', 'Rim', 'Pack', 'Lusin']);
