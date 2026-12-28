<?php
/**
 * REST API Barang PT ABC
 * Endpoint: /api/barang.php
 *
 * GET  /api/barang.php?page=1&limit=10&search=&kategori=&sort=id&order=desc
 * POST /api/barang.php (JSON atau form-data untuk menambah data barang baru)
 */

$startTime = microtime(true);

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Accept');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

require_once dirname(__DIR__) . '/config/database.php';

function sendJson(array $payload, int $statusCode = 200): void
{
    http_response_code($statusCode);
    echo json_encode($payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

function fetchSummary(PDO $pdo): array
{
    $overall = $pdo->query("
        SELECT
            COUNT(*) AS total_barang,
            COALESCE(SUM(stok), 0) AS total_stok,
            COALESCE(SUM(stok * harga), 0) AS total_nilai_aset
        FROM barang
    ")->fetch();

    $totalBarang = (int) ($overall['total_barang'] ?? 0);
    $totalStok   = (int) ($overall['total_stok'] ?? 0);
    $totalNilai  = (int) ($overall['total_nilai_aset'] ?? 0);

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

    $rekapKategori = [];
    foreach (KATEGORI_LIST as $kat) {
        $itemCount = isset($byCat[$kat]) ? (int) $byCat[$kat]['jumlah_item'] : 0;
        $catStok   = isset($byCat[$kat]) ? (int) $byCat[$kat]['total_stok'] : 0;
        $catNilai  = isset($byCat[$kat]) ? (int) $byCat[$kat]['total_nilai'] : 0;
        $persen    = $totalBarang > 0 ? round(($itemCount / $totalBarang) * 100, 1) : 0.0;

        $rekapKategori[] = [
            'kategori'    => $kat,
            'jumlah_item' => $itemCount,
            'persentase'  => $persen,
            'total_stok'  => $catStok,
            'total_nilai' => $catNilai,
        ];
    }

    return [
        'total_barang'     => $totalBarang,
        'total_stok'       => $totalStok,
        'total_nilai_aset' => $totalNilai,
        'rekap_kategori'   => $rekapKategori,
    ];
}

function normalizeRow(array $row): array
{
    return [
        'id'            => (int) $row['id'],
        'kode_barang'   => (string) $row['kode_barang'],
        'nama_barang'   => (string) $row['nama_barang'],
        'kategori'      => (string) $row['kategori'],
        'stok'          => (int) $row['stok'],
        'satuan'        => (string) $row['satuan'],
        'harga'         => (int) $row['harga'],
        'subtotal'      => (int) $row['stok'] * (int) $row['harga'],
        'lokasi_gudang' => (string) $row['lokasi_gudang'],
        'keterangan'    => $row['keterangan'] !== null ? (string) $row['keterangan'] : '',
        'created_at'    => (string) $row['created_at'],
    ];
}

try {
    $pdo    = Database::getConnection();
    $driver = Database::getActiveDriver();
    $method = $_SERVER['REQUEST_METHOD'];

    if ($method === 'GET') {
        $pageRaw  = $_GET['page'] ?? 1;
        $limitRaw = $_GET['limit'] ?? 10;
        $search   = trim((string) ($_GET['search'] ?? ''));
        $kategori = trim((string) ($_GET['kategori'] ?? ''));
        $sortRaw  = strtolower(trim((string) ($_GET['sort'] ?? 'id')));
        $orderRaw = strtolower(trim((string) ($_GET['order'] ?? 'desc')));

        $page = max(1, (int) $pageRaw);
        $showAll = strtolower((string) $limitRaw) === 'all';
        $limit = $showAll ? 2000 : max(1, min(100, (int) $limitRaw));

        $allowedSorts = ['id', 'kode_barang', 'nama_barang', 'kategori', 'stok', 'harga', 'lokasi_gudang', 'created_at'];
        $sort  = in_array($sortRaw, $allowedSorts, true) ? $sortRaw : 'id';
        $order = $orderRaw === 'asc' ? 'ASC' : 'DESC';

        $whereParts = [];
        $params     = [];

        if ($kategori !== '' && in_array($kategori, KATEGORI_LIST, true)) {
            $whereParts[] = 'kategori = :kategori';
            $params[':kategori'] = $kategori;
        }

        if ($search !== '') {
            $whereParts[] = '(LOWER(kode_barang) LIKE LOWER(:s1) OR LOWER(nama_barang) LIKE LOWER(:s2) OR LOWER(kategori) LIKE LOWER(:s3) OR LOWER(lokasi_gudang) LIKE LOWER(:s4) OR LOWER(COALESCE(keterangan, \'\')) LIKE LOWER(:s5))';
            $likeTerm = '%' . $search . '%';
            $params[':s1'] = $likeTerm;
            $params[':s2'] = $likeTerm;
            $params[':s3'] = $likeTerm;
            $params[':s4'] = $likeTerm;
            $params[':s5'] = $likeTerm;
        }

        $whereSql = $whereParts ? ('WHERE ' . implode(' AND ', $whereParts)) : '';

        // Hitung total hasil sesuai filter/pencarian
        $countStmt = $pdo->prepare("SELECT COUNT(*) FROM barang {$whereSql}");
        foreach ($params as $k => $v) {
            $countStmt->bindValue($k, $v, PDO::PARAM_STR);
        }
        $countStmt->execute();
        $totalFiltered = (int) $countStmt->fetchColumn();

        $totalPages = $totalFiltered > 0 ? (int) ceil($totalFiltered / $limit) : 1;
        if ($page > $totalPages) {
            $page = $totalPages;
        }
        $offset = ($page - 1) * $limit;

        $dataSql = "
            SELECT id, kode_barang, nama_barang, kategori, stok, satuan, harga, lokasi_gudang, keterangan, created_at
            FROM barang
            {$whereSql}
            ORDER BY {$sort} {$order}, id DESC
            LIMIT :limit OFFSET :offset
        ";
        $dataStmt = $pdo->prepare($dataSql);
        foreach ($params as $k => $v) {
            $dataStmt->bindValue($k, $v, PDO::PARAM_STR);
        }
        $dataStmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $dataStmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $dataStmt->execute();

        $items = array_map('normalizeRow', $dataStmt->fetchAll());
        $from  = $totalFiltered > 0 ? ($offset + 1) : 0;
        $to    = $totalFiltered > 0 ? min($offset + count($items), $totalFiltered) : 0;

        $elapsedMs = round((microtime(true) - $startTime) * 1000, 2);

        sendJson([
            'status'  => 'success',
            'message' => 'Data barang PT ABC berhasil diambil',
            'meta'    => [
                'database_driver'  => $driver,
                'page'             => $page,
                'per_page'         => $limit,
                'total_filtered'   => $totalFiltered,
                'total_pages'      => $totalPages,
                'from'             => $from,
                'to'               => $to,
                'search'           => $search,
                'kategori'         => $kategori,
                'sort'             => $sort,
                'order'            => strtolower($order),
                'response_time_ms' => $elapsedMs,
            ],
            'summary' => fetchSummary($pdo),
            'data'    => $items,
        ], 200);
    }

    if ($method === 'POST') {
        $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
        $input = [];

        if (stripos($contentType, 'application/json') !== false) {
            $rawBody = file_get_contents('php://input');
            $decoded = json_decode($rawBody ?: '{}', true);
            if (!is_array($decoded)) {
                sendJson([
                    'status'  => 'error',
                    'message' => 'Format JSON request tidak valid.',
                ], 400);
            }
            $input = $decoded;
        } else {
            $input = $_POST;
            if (empty($input)) {
                $rawBody = file_get_contents('php://input');
                $decoded = json_decode($rawBody ?: '', true);
                if (is_array($decoded)) {
                    $input = $decoded;
                }
            }
        }

        $kodeBarang   = strtoupper(trim((string) ($input['kode_barang'] ?? '')));
        $namaBarang   = trim((string) ($input['nama_barang'] ?? ''));
        $kategori     = trim((string) ($input['kategori'] ?? ''));
        $stokRaw      = $input['stok'] ?? null;
        $satuan       = trim((string) ($input['satuan'] ?? 'Unit'));
        $hargaRaw     = $input['harga'] ?? null;
        $lokasiGudang = trim((string) ($input['lokasi_gudang'] ?? ''));
        $keterangan   = trim((string) ($input['keterangan'] ?? ''));

        $errors = [];

        if ($namaBarang === '' || mb_strlen($namaBarang) < 2) {
            $errors['nama_barang'] = 'Nama barang wajib diisi minimal 2 karakter.';
        } elseif (mb_strlen($namaBarang) > 150) {
            $errors['nama_barang'] = 'Nama barang maksimal 150 karakter.';
        }

        if (!in_array($kategori, KATEGORI_LIST, true)) {
            $errors['kategori'] = 'Kategori wajib dipilih: Elektronik, Pecah Belah, atau ATK.';
        }

        if ($stokRaw === null || $stokRaw === '' || !is_numeric($stokRaw) || (int) $stokRaw < 0) {
            $errors['stok'] = 'Stok wajib berupa angka bulat >= 0.';
        }

        if ($hargaRaw === null || $hargaRaw === '' || !is_numeric($hargaRaw) || (int) $hargaRaw < 0) {
            $errors['harga'] = 'Harga satuan wajib berupa angka >= 0.';
        }

        if ($satuan === '') {
            $satuan = 'Unit';
        } elseif (mb_strlen($satuan) > 30) {
            $errors['satuan'] = 'Satuan maksimal 30 karakter.';
        }

        if ($kodeBarang !== '') {
            if (!preg_match('/^[A-Z0-9\-_]{3,25}$/', $kodeBarang)) {
                $errors['kode_barang'] = 'Kode barang hanya boleh huruf, angka, tanda hubung (-), panjang 3–25 karakter.';
            } else {
                $cek = $pdo->prepare('SELECT 1 FROM barang WHERE kode_barang = :kode LIMIT 1');
                $cek->execute([':kode' => $kodeBarang]);
                if ($cek->fetchColumn()) {
                    $errors['kode_barang'] = "Kode barang '{$kodeBarang}' sudah digunakan.";
                }
            }
        }

        if (!empty($errors)) {
            sendJson([
                'status'  => 'error',
                'message' => 'Validasi data gagal. Periksa kembali isian form.',
                'errors'  => $errors,
            ], 422);
        }

        if ($kodeBarang === '') {
            $kodeBarang = Database::generateNextKode($pdo, $kategori);
        }

        if ($lokasiGudang === '') {
            $defaultGudang = [
                'Elektronik'  => 'Gudang A - Rak 01A',
                'Pecah Belah' => 'Gudang B - Rak 01A',
                'ATK'         => 'Gudang C - Rak 01A',
            ];
            $lokasiGudang = $defaultGudang[$kategori] ?? 'Gudang A - Rak 01A';
        }

        $stok  = (int) $stokRaw;
        $harga = (int) $hargaRaw;
        $now   = date('Y-m-d H:i:s');

        $stmt = $pdo->prepare("
            INSERT INTO barang (kode_barang, nama_barang, kategori, stok, satuan, harga, lokasi_gudang, keterangan, created_at)
            VALUES (:kode_barang, :nama_barang, :kategori, :stok, :satuan, :harga, :lokasi_gudang, :keterangan, :created_at)
        ");
        $stmt->execute([
            ':kode_barang'   => $kodeBarang,
            ':nama_barang'   => $namaBarang,
            ':kategori'      => $kategori,
            ':stok'          => $stok,
            ':satuan'        => $satuan,
            ':harga'         => $harga,
            ':lokasi_gudang' => $lokasiGudang,
            ':keterangan'    => $keterangan !== '' ? $keterangan : null,
            ':created_at'    => $now,
        ]);

        $newId = (int) $pdo->lastInsertId();
        $fetchNew = $pdo->prepare('SELECT id, kode_barang, nama_barang, kategori, stok, satuan, harga, lokasi_gudang, keterangan, created_at FROM barang WHERE id = :id');
        $fetchNew->execute([':id' => $newId]);
        $created = normalizeRow($fetchNew->fetch());

        sendJson([
            'status'  => 'success',
            'message' => "Data barang '{$namaBarang}' ({$kodeBarang}) berhasil ditambahkan!",
            'data'    => $created,
            'summary' => fetchSummary($pdo),
        ], 201);
    }

    sendJson([
        'status'  => 'error',
        'message' => 'Method HTTP tidak didukung. Gunakan GET atau POST.',
    ], 405);
} catch (Throwable $e) {
    sendJson([
        'status'  => 'error',
        'message' => 'Terjadi kesalahan pada server/database: ' . $e->getMessage(),
    ], 500);
}
