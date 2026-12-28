<?php
/**
 * REST API Rekap & Statistik Barang per Kategori PT ABC
 * Endpoint: /api/rekap.php
 */

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');

require_once dirname(__DIR__) . '/config/database.php';

try {
    $pdo = Database::getConnection();

    $overall = $pdo->query("
        SELECT
            COUNT(*) AS total_barang,
            COALESCE(SUM(stok), 0) AS total_stok,
            COALESCE(SUM(stok * harga), 0) AS total_nilai_aset
        FROM barang
    ")->fetch();

    $totalBarang = (int) ($overall['total_barang'] ?? 0);

    $rows = $pdo->query("
        SELECT
            kategori,
            COUNT(*) AS jumlah_item,
            COALESCE(SUM(stok), 0) AS total_stok,
            COALESCE(SUM(stok * harga), 0) AS total_nilai
        FROM barang
        GROUP BY kategori
    ")->fetchAll();

    $byCat = [];
    foreach ($rows as $row) {
        $byCat[$row['kategori']] = $row;
    }

    $rekap = [];
    foreach (KATEGORI_LIST as $kat) {
        $jumlah = isset($byCat[$kat]) ? (int) $byCat[$kat]['jumlah_item'] : 0;
        $rekap[] = [
            'kategori'    => $kat,
            'jumlah_item' => $jumlah,
            'persentase'  => $totalBarang > 0 ? round(($jumlah / $totalBarang) * 100, 1) : 0.0,
            'total_stok'  => isset($byCat[$kat]) ? (int) $byCat[$kat]['total_stok'] : 0,
            'total_nilai' => isset($byCat[$kat]) ? (int) $byCat[$kat]['total_nilai'] : 0,
        ];
    }

    echo json_encode([
        'status'          => 'success',
        'message'         => 'Rekapitulasi data barang PT ABC per kategori',
        'database_driver' => Database::getActiveDriver(),
        'total_barang'    => $totalBarang,
        'total_stok'      => (int) ($overall['total_stok'] ?? 0),
        'total_nilai_aset'=> (int) ($overall['total_nilai_aset'] ?? 0),
        'rekap_kategori'  => $rekap,
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'status'  => 'error',
        'message' => 'Gagal mengambil data rekap: ' . $e->getMessage(),
    ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
}
