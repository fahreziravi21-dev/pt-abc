<?php
/**
 * Koneksi Database PDO (Mendukung MySQL/MariaDB & SQLite Fallback)
 * Sistem Big Data Barang PT ABC
 */

require_once __DIR__ . '/config.php';

class Database
{
    private static ?PDO $pdo = null;
    private static string $activeDriver = '';
    private static ?string $mysqlError = null;

    public static function getConnection(): PDO
    {
        if (self::$pdo !== null) {
            return self::$pdo;
        }

        $driver = strtolower(DB_DRIVER);

        if ($driver === 'mysql') {
            self::$pdo = self::connectMysql();
            self::$activeDriver = 'mysql';
            return self::$pdo;
        }

        if ($driver === 'sqlite') {
            self::$pdo = self::connectSqlite();
            self::$activeDriver = 'sqlite';
            return self::$pdo;
        }

        // Mode 'auto': utamakan MySQL jika tersedia, fallback ke SQLite lokal jika MySQL tidak aktif
        try {
            if (!self::isMysqlPortReachable()) {
                throw new RuntimeException('Port MySQL lokal tidak aktif.');
            }
            self::$pdo = self::connectMysql();
            self::$activeDriver = 'mysql';
            return self::$pdo;
        } catch (Throwable $e) {
            self::$mysqlError = $e->getMessage();
            self::$pdo = self::connectSqlite();
            self::$activeDriver = 'sqlite';
            return self::$pdo;
        }
    }

    private static function isMysqlPortReachable(): bool
    {
        $host = DB_HOST === 'localhost' ? '127.0.0.1' : DB_HOST;
        $port = (int) DB_PORT;
        $isLocal = in_array($host, ['127.0.0.1', '::1'], true);
        $timeoutSec = $isLocal ? 0 : 1;
        $timeoutUsec = $isLocal ? 80000 : 500000;

        $errno = 0;
        $errstr = '';
        $sock = @stream_socket_client(
            "tcp://{$host}:{$port}",
            $errno,
            $errstr,
            $isLocal ? 0.1 : 1.5,
            STREAM_CLIENT_CONNECT | STREAM_CLIENT_ASYNC_CONNECT
        );

        if (!$sock) {
            return false;
        }

        $read = [];
        $write = [$sock];
        $except = [$sock];
        $ready = @stream_select($read, $write, $except, $timeoutSec, $timeoutUsec);
        $connected = ($ready !== false && $ready > 0 && count($write) > 0 && count($except) === 0);
        @fclose($sock);

        return $connected;
    }

    public static function getActiveDriver(): string
    {
        if (self::$pdo === null) {
            self::getConnection();
        }
        return self::$activeDriver;
    }

    public static function getMysqlError(): ?string
    {
        return self::$mysqlError;
    }

    private static function connectMysql(): PDO
    {
        $dsn = sprintf(
            'mysql:host=%s;port=%s;dbname=%s;charset=%s',
            DB_HOST,
            DB_PORT,
            DB_NAME,
            DB_CHARSET
        );

        $options = [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
            PDO::ATTR_TIMEOUT            => 2,
        ];

        return new PDO($dsn, DB_USER, DB_PASS, $options);
    }

    private static function connectSqlite(): PDO
    {
        $dir = dirname(SQLITE_PATH);
        if (!is_dir($dir)) {
            mkdir($dir, 0775, true);
        }

        $pdo = new PDO('sqlite:' . SQLITE_PATH, null, null, [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]);

        $pdo->exec('PRAGMA journal_mode = WAL;');
        $pdo->exec('PRAGMA synchronous = NORMAL;');
        self::ensureSqliteSchema($pdo);

        return $pdo;
    }

    public static function ensureMysqlSchema(PDO $pdo): void
    {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS barang (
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
        ");
    }

    public static function ensureSqliteSchema(PDO $pdo): void
    {
        $pdo->exec("
            CREATE TABLE IF NOT EXISTS barang (
                id INTEGER PRIMARY KEY AUTOINCREMENT,
                kode_barang TEXT NOT NULL UNIQUE,
                nama_barang TEXT NOT NULL,
                kategori TEXT NOT NULL CHECK(kategori IN ('Elektronik', 'Pecah Belah', 'ATK')),
                stok INTEGER NOT NULL DEFAULT 0,
                satuan TEXT NOT NULL DEFAULT 'Unit',
                harga INTEGER NOT NULL DEFAULT 0,
                lokasi_gudang TEXT NOT NULL DEFAULT 'Gudang A - Rak 01',
                keterangan TEXT DEFAULT NULL,
                created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
            );
            CREATE INDEX IF NOT EXISTS idx_barang_kategori ON barang(kategori);
            CREATE INDEX IF NOT EXISTS idx_barang_nama ON barang(nama_barang);
            CREATE INDEX IF NOT EXISTS idx_barang_gudang ON barang(lokasi_gudang);
        ");
    }

    /**
     * Menghasilkan kode barang otomatis sesuai kategori, misal ELK-0381
     */
    public static function generateNextKode(PDO $pdo, string $kategori): string
    {
        $prefixMap = [
            'Elektronik'  => 'ELK',
            'Pecah Belah' => 'PBL',
            'ATK'         => 'ATK',
        ];
        $prefix = $prefixMap[$kategori] ?? 'BRG';

        $stmt = $pdo->prepare("SELECT kode_barang FROM barang WHERE kode_barang LIKE :prefix ORDER BY kode_barang DESC LIMIT 1");
        $stmt->execute([':prefix' => $prefix . '-%']);
        $last = $stmt->fetchColumn();

        $nextNum = 1;
        if ($last && preg_match('/-(\d+)$/', $last, $matches)) {
            $nextNum = ((int) $matches[1]) + 1;
        }

        // Pastikan benar-benar unik
        while (true) {
            $candidate = sprintf('%s-%04d', $prefix, $nextNum);
            $check = $pdo->prepare('SELECT 1 FROM barang WHERE kode_barang = :kode LIMIT 1');
            $check->execute([':kode' => $candidate]);
            if (!$check->fetchColumn()) {
                return $candidate;
            }
            $nextNum++;
        }
    }
}
