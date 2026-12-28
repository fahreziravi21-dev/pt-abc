<?php
/**
 * Halaman Setup & Pemeriksaan Database - Sistem Big Data Barang PT ABC
 * Memudahkan instalasi awal di hosting gratis (InfinityFree / Alwaysdata / XAMPP)
 * tanpa harus repot import manual jika tabel masih kosong.
 */

require_once __DIR__ . '/database/seed.php';

$statusMessage = '';
$statusType    = 'info';
$driver        = '';
$totalRows     = 0;
$rekap         = [];
$connected     = false;
$errorDetail   = '';

try {
    $pdo       = Database::getConnection();
    $driver    = Database::getActiveDriver();
    $connected = true;

    if ($driver === 'mysql') {
        Database::ensureMysqlSchema($pdo);
    } else {
        Database::ensureSqliteSchema($pdo);
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
        if ($_POST['action'] === 'seed_1000') {
            $confirmReset = isset($_POST['confirm_reset']) && $_POST['confirm_reset'] === '1';
            $currentCount = (int) $pdo->query('SELECT COUNT(*) FROM barang')->fetchColumn();

            if ($currentCount > 0 && !$confirmReset) {
                $statusType    = 'warning';
                $statusMessage = "Tabel sudah berisi {$currentCount} data. Centang konfirmasi reset jika ingin mengisi ulang tepat 1.000 data dummy.";
            } else {
                $records  = buildDummyRecords();
                $inserted = seedDatabase($pdo, $driver, $records, true);
                $statusType    = 'success';
                $statusMessage = "Berhasil! {$inserted} data dummy barang PT ABC telah dimasukkan ke database ({$driver}).";
            }
        }
    }

    $totalRows = (int) $pdo->query('SELECT COUNT(*) FROM barang')->fetchColumn();
    $rekap     = $pdo->query('SELECT kategori, COUNT(*) AS jumlah FROM barang GROUP BY kategori ORDER BY kategori')->fetchAll();
} catch (Throwable $e) {
    $errorDetail = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Setup Database — <?= htmlspecialchars(APP_NAME) ?></title>
    <style>
        * { box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background: #f1f5f9;
            color: #0f172a;
            margin: 0;
            padding: 32px 16px;
        }
        .card {
            max-width: 680px;
            margin: 0 auto;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 28px;
            box-shadow: 0 10px 25px -10px rgba(15, 23, 42, 0.08);
        }
        h1 { margin: 0 0 6px; font-size: 1.4rem; color: #1e3a8a; }
        .sub { color: #64748b; margin: 0 0 24px; font-size: 0.92rem; }
        .alert {
            padding: 12px 16px;
            border-radius: 10px;
            margin-bottom: 18px;
            font-size: 0.92rem;
        }
        .alert.success { background: #ecfdf5; color: #065f46; border: 1px solid #a7f3d0; }
        .alert.warning { background: #fffbeb; color: #92400e; border: 1px solid #fde68a; }
        .alert.error   { background: #fef2f2; color: #991b1b; border: 1px solid #fecaca; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; margin-bottom: 20px; }
        .stat {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 14px;
        }
        .stat .label { font-size: 0.78rem; color: #64748b; text-transform: uppercase; letter-spacing: 0.04em; }
        .stat .val { font-size: 1.35rem; font-weight: 700; margin-top: 4px; color: #0f172a; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 22px; font-size: 0.92rem; }
        th, td { text-align: left; padding: 10px 12px; border-bottom: 1px solid #e2e8f0; }
        th { background: #f8fafc; color: #475569; font-weight: 600; }
        .actions { display: flex; flex-wrap: wrap; gap: 10px; align-items: center; margin-top: 16px; }
        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 10px 18px; border-radius: 10px; font-weight: 600;
            font-size: 0.9rem; cursor: pointer; text-decoration: none; border: none;
        }
        .btn-primary { background: #2563eb; color: #fff; }
        .btn-primary:hover { background: #1d4ed8; }
        .btn-outline { background: #fff; color: #1e293b; border: 1px solid #cbd5e1; }
        .btn-outline:hover { background: #f8fafc; }
        label.check { display: flex; align-items: center; gap: 8px; font-size: 0.88rem; color: #475569; margin-bottom: 12px; }
        code { background: #f1f5f9; padding: 2px 6px; border-radius: 6px; font-size: 0.85rem; }
    </style>
</head>
<body>
<div class="card">
    <h1>Setup Database — PT ABC</h1>
    <p class="sub">Pemeriksaan koneksi database dan inisialisasi 1.000 data dummy untuk hosting maupun lokal.</p>

    <?php if ($statusMessage): ?>
        <div class="alert <?= htmlspecialchars($statusType) ?>"><?= htmlspecialchars($statusMessage) ?></div>
    <?php endif; ?>

    <?php if (!$connected): ?>
        <div class="alert error">
            <strong>Koneksi Database Gagal:</strong> <?= htmlspecialchars($errorDetail) ?><br>
            Periksa pengaturan <code>config/config.php</code> (DB_HOST, DB_NAME, DB_USER, DB_PASS).
        </div>
    <?php else: ?>
        <div class="grid">
            <div class="stat">
                <div class="label">Driver Aktif</div>
                <div class="val"><?= htmlspecialchars(strtoupper($driver)) ?></div>
            </div>
            <div class="stat">
                <div class="label">Total Data Barang</div>
                <div class="val"><?= number_format($totalRows, 0, ',', '.') ?> Data</div>
            </div>
        </div>

        <?php if (!empty($rekap)): ?>
            <table>
                <thead>
                    <tr><th>Kategori</th><th>Jumlah Data</th></tr>
                </thead>
                <tbody>
                    <?php foreach ($rekap as $r): ?>
                        <tr>
                            <td><?= htmlspecialchars($r['kategori']) ?></td>
                            <td><strong><?= number_format((int) $r['jumlah'], 0, ',', '.') ?></strong></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>

        <form method="post">
            <input type="hidden" name="action" value="seed_1000">
            <?php if ($totalRows > 0): ?>
                <label class="check">
                    <input type="checkbox" name="confirm_reset" value="1">
                    Reset tabel &amp; isi ulang tepat 1.000 data dummy (Elektronik 380, Pecah Belah 290, ATK 330)
                </label>
            <?php endif; ?>
            <div class="actions">
                <button type="submit" class="btn btn-primary">
                    <?= $totalRows === 0 ? 'Buat Tabel & Isi 1.000 Data Dummy' : 'Isi Ulang 1.000 Data Dummy' ?>
                </button>
                <a href="index.php" class="btn btn-outline">Buka Dashboard Web</a>
                <a href="api/barang.php" target="_blank" class="btn btn-outline">Uji API JSON</a>
            </div>
        </form>
    <?php endif; ?>
</div>
</body>
</html>
