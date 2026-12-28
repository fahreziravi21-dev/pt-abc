<?php
/**
 * Direktori Endpoint API - Sistem Big Data Barang PT ABC
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

$scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost:8080';
$base = rtrim(dirname($_SERVER['SCRIPT_NAME'] ?? '/api'), '/\\');
$prefix = "{$scheme}://{$host}{$base}";

echo json_encode([
    'aplikasi' => 'REST API Sistem Big Data Barang PT ABC',
    'versi' => '1.0.0',
    'kategori' => ['Elektronik', 'Pecah Belah', 'ATK'],
    'endpoints' => [
        [
            'method' => 'GET',
            'url' => "{$prefix}/barang.php",
            'deskripsi' => 'Menampilkan data barang dengan paging 10 data per halaman (default)',
            'contoh' => [
                "{$prefix}/barang.php?page=1&limit=10",
                "{$prefix}/barang.php?search=Laptop",
                "{$prefix}/barang.php?kategori=Elektronik&page=1&limit=10",
                "{$prefix}/barang.php?kategori=ATK&sort=harga&order=desc",
            ],
        ],
        [
            'method' => 'POST',
            'url' => "{$prefix}/barang.php",
            'deskripsi' => 'Menambahkan data barang baru (JSON atau form-data)',
            'contoh_body' => [
                'nama_barang' => 'Laptop Lenovo ThinkPad E14 Gen 5',
                'kategori' => 'Elektronik',
                'stok' => 25,
                'satuan' => 'Unit',
                'harga' => 13500000,
                'lokasi_gudang' => 'Gudang A - Rak 03B',
                'keterangan' => 'Pengadaan divisi IT PT ABC',
            ],
        ],
        [
            'method' => 'GET',
            'url' => "{$prefix}/rekap.php",
            'deskripsi' => 'Menampilkan informasi total barang dan rekap jumlah barang per kategori',
        ],
    ],
], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
