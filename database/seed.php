<?php
/**
 * Generator & Seeder 1.000 Data Dummy Barang PT ABC
 *
 * Kategori resmi:
 * - Elektronik  : 380 data
 * - Pecah Belah : 290 data
 * - ATK         : 330 data
 * Total         : 1.000 data dummy
 *
 * Menjalankan lewat CLI:
 *   php database/seed.php          -> Seed ke database aktif (MySQL/SQLite) & generate pt_abc_1000_data.sql
 *   php database/seed.php --sql    -> Hanya generate ulang file database/pt_abc_1000_data.sql
 */

require_once dirname(__DIR__) . '/config/database.php';

function buildDummyRecords(): array
{
    // Seed deterministik agar hasil 1.000 data konsisten antara SQLite & file .sql MySQL
    mt_srand(20261228);

    $catalog = [
        'Elektronik' => [
            'prefix'  => 'ELK',
            'count'   => 380,
            'gudang'  => 'Gudang A',
            'items'   => [
                ['Laptop Bisnis', 'Unit', 6500000, 18500000, ['14 Inch i5', '14 Inch i7', '15.6 Inch Ryzen 5', '13.3 Inch Pro', 'Touchscreen 14 Inch']],
                ['Monitor LED', 'Unit', 1450000, 5200000, ['22 Inch FHD', '24 Inch IPS', '27 Inch QHD', '27 Inch 4K', '32 Inch Curved']],
                ['Printer LaserJet', 'Unit', 1850000, 7400000, ['Monochrome A4', 'Color Duplex', 'All-in-One WiFi', 'Network Pro', 'High-Speed A4']],
                ['Printer InkTank', 'Unit', 2100000, 4800000, ['Print Scan Copy', 'WiFi Duplex', 'EcoTank A4', 'Photo Series', 'Office Multi']],
                ['Router Wi-Fi', 'Unit', 320000, 2650000, ['Dual Band AC1200', 'Wi-Fi 6 AX1800', 'Wi-Fi 6 AX3000', 'Mesh 2-Pack', 'Gigabit 4-Port']],
                ['Proyektor LCD', 'Unit', 4200000, 12500000, ['3600 Lumens XGA', '4000 Lumens WXGA', '4200 Lumens FHD', 'Portable Mini', 'Short Throw']],
                ['Keyboard Mechanical', 'Unit', 350000, 1450000, ['Blue Switch TKL', 'Red Switch Fullsize', 'Wireless Silent', 'Low Profile RGB', 'Office Ergonomic']],
                ['Mouse Wireless', 'Unit', 125000, 890000, ['Silent Click 2.4GHz', 'Bluetooth Multi-Device', 'Ergonomic Vertical', 'Rechargeable Pro', 'Optical Precision']],
                ['UPS Backup Listrik', 'Unit', 750000, 4200000, ['650VA AVR', '1000VA LCD', '1200VA Sinewave', '1500VA Pro', '2000VA Rackmount']],
                ['Scanner Dokumen', 'Unit', 1650000, 6800000, ['Flatbed A4', 'ADF Duplex 40ppm', 'Portable USB-C', 'High-Speed Folio', 'OCR Enterprise']],
                ['AC Split Inverter', 'Unit', 3800000, 9600000, ['0.5 PK Low Watt', '1 PK Inverter', '1.5 PK Plasma', '2 PK Commercial', '1 PK Fast Cooling']],
                ['Smart TV Display', 'Unit', 3200000, 14500000, ['43 Inch 4K UHD', '50 Inch Android TV', '55 Inch QLED', '65 Inch Meeting Display', '32 Inch Digital']],
                ['Webcam Conference', 'Unit', 280000, 2400000, ['1080p AutoFocus', '4K HDR Dual Mic', 'Wide Angle 120deg', 'PTZ Meeting Room', 'Ring Light FHD']],
                ['SSD NVMe Internal', 'Unit', 450000, 2900000, ['256GB Gen3', '512GB Gen4', '1TB Gen4 Pro', '2TB Enterprise', '500GB Heatsink']],
                ['Harddisk Eksternal', 'Unit', 720000, 3100000, ['1TB USB 3.2', '2TB Shockproof', '4TB Backup Plus', '5TB Portable', '2TB Type-C']],
                ['Switch Hub Jaringan', 'Unit', 220000, 3600000, ['8-Port Gigabit', '16-Port Managed', '24-Port PoE+', '5-Port Desktop', '16-Port Rackmount']],
                ['Kamera CCTV IP', 'Unit', 380000, 2100000, ['2MP Indoor Dome', '4MP Outdoor Bullet', '5MP ColorVu', 'PTZ Smart WiFi', '4MP Audio Built-in']],
                ['Speaker Konferensi', 'Unit', 550000, 3200000, ['Bluetooth 360 Mic', 'USB-C Portable', 'Active Stereo 40W', 'Meeting Pro', 'Wireless Dual']],
                ['Kipas Angin Industri', 'Unit', 420000, 1850000, ['Stand 18 Inch', 'Wall Fan 20 Inch', 'Air Circulator 16 Inch', 'Tower Fan Remote', 'Heavy Duty 24 Inch']],
                ['Lampu LED Panel', 'Unit', 95000, 480000, ['18W Cool Daylight', '36W Recessed 60x60', '48W Slim Office', '24W Warm White', '12W Downlight']],
            ],
            'brands'  => ['Samsung', 'LG', 'Lenovo', 'Asus', 'HP', 'Dell', 'Epson', 'Canon', 'Logitech', 'TP-Link', 'Philips', 'Panasonic', 'Acer', 'Sony', 'Hikvision', 'APC'],
            'notes'   => [
                'Garansi resmi distributor 2 tahun',
                'Lulus QC Gudang PT ABC',
                'Standar operasional kantor & proyek',
                'Dilengkapi kartu garansi & manual Indonesia',
                'Stok siap distribusi cabang',
                'Hemat daya & bersertifikat SNI',
            ],
        ],
        'Pecah Belah' => [
            'prefix'  => 'PBL',
            'count'   => 290,
            'gudang'  => 'Gudang B',
            'items'   => [
                ['Gelas Kaca Tumbler', 'Set', 45000, 220000, ['Isi 6 Pcs 300ml', 'Isi 6 Pcs 350ml', 'Isi 4 Pcs Kristal', 'Bening Tebal 250ml', 'Motif Ulir 320ml']],
                ['Cangkir Keramik Kantor', 'Set', 85000, 340000, ['Isi 6 + Lepek Putih', 'Isi 4 Minimalis', '220ml Polos Elegan', '250ml Lis Emas', 'Kopi Espresso 150ml']],
                ['Piring Makan Porselen', 'Lusin', 140000, 480000, ['Diameter 9 Inch Polos', 'Diameter 10 Inch Cekung', 'Diameter 10.5 Inch Hotel', 'Motif Klasik Biru', 'Putih Glaze Tebal']],
                ['Mangkok Sup Keramik', 'Lusin', 115000, 390000, ['Diameter 6 Inch', 'Diameter 7 Inch Ramen', 'Diameter 5.5 Inch Polos', 'Tutup Keramik 6 Inch', 'Motif Batik Halus']],
                ['Teko Kaca Borosilikat', 'Unit', 95000, 325000, ['1.2 Liter Saringan Teh', '1.5 Liter Tahan Panas', '1.8 Liter Tutup Bamboo', '1 Liter Minimalis', '2 Liter Pitcher']],
                ['Toples Kaca Kedap Udara', 'Set', 75000, 290000, ['Isi 3 Ukuran S/M/L', '800ml Tutup Karet', '1200ml Klip Stainless', '500ml Wadah Bumbu', '1500ml Kristal']],
                ['Botol Minum Kaca', 'Pcs', 35000, 145000, ['500ml Sarung Silikon', '600ml Tutup Kayu', '450ml Infuser Teh', '750ml Borosilikat', '420ml Bening']],
                ['Vas Bunga Kaca Kristal', 'Unit', 68000, 385000, ['Tinggi 20cm Bening', 'Tinggi 25cm Facet', 'Tinggi 30cm Nordik', 'Keramik Matte Putih', 'Silinder Tebal 22cm']],
                ['Piring Saji Oval Porselen', 'Pcs', 48000, 195000, ['Ukuran 12 Inch', 'Ukuran 14 Inch', 'Ukuran 16 Inch Prasmanan', 'Putih Hotelware', 'Lis Perak Elegan']],
                ['Wadah Makanan Kaca', 'Set', 110000, 360000, ['Isi 3 Oven Safe', 'Isi 4 Tutup Pengunci', '1000ml Persegi', '640ml Bulat', '1500ml Pyrex Grade']],
                ['Mug Keramik Eksklusif', 'Box', 90000, 280000, ['Isi 6 Pcs 330ml', 'Putih Polos Souvenir', 'Two-Tone Navy 350ml', 'Tutup Sendok Keramik', 'Matte Grey 320ml']],
                ['Dispenser Minuman Kaca', 'Unit', 165000, 520000, ['4 Liter Keran Stainless', '5 Liter + Rak Besi', '8 Liter Prasmanan', '3.5 Liter Kaca Tebal', '6 Liter Tutup Kaca']],
                ['Gelas Jus Kaki Tinggi', 'Set', 78000, 265000, ['Isi 6 Pcs 380ml', 'Isi 6 Pcs 420ml', 'Goblet Kristal 400ml', 'Highball 350ml', 'Slim Glass 300ml']],
                ['Mangkok Salad Kaca Besar', 'Pcs', 55000, 210000, ['Diameter 22cm Bening', 'Diameter 26cm Tebal', 'Diameter 24cm Motif Daun', '20cm Kaca Tempered', '28cm Saji Keluarga']],
                ['Set Cangkir Teh Porselen', 'Set', 175000, 640000, ['6 Cangkir + Teko', '4 Cangkir + Rak Besi', '6 Cangkir Motif Bunga', 'English Tea Set 13 Pcs', 'Minimalis Putih 12 Pcs']],
                ['Piring Kue & Dessert', 'Lusin', 95000, 310000, ['Diameter 7 Inch', 'Diameter 6.5 Inch', 'Persegi 7 Inch', 'Motif Marble 7.5 Inch', 'Bening Kaca 7 Inch']],
            ],
            'brands'  => ['Luminarc', 'Kedaung', 'Vicenza', 'Saint James', 'Sango', 'Kopin', 'Pyrex', 'Duralex', 'LocknLock', 'Nakami', 'Indokeramik', 'Ikea'],
            'notes'   => [
                'FRAGILE - Wajib packing bubble wrap & kayu',
                'Food grade & bebas timbal (SNI)',
                'Aman untuk mesin pencuci piring (dishwasher safe)',
                'Tahan suhu panas hingga 120°C',
                'Kemasan kardus bersekat anti benturan',
                'Kualitas hotel & katering PT ABC',
            ],
        ],
        'ATK' => [
            'prefix'  => 'ATK',
            'count'   => 330,
            'gudang'  => 'Gudang C',
            'items'   => [
                ['Kertas HVS A4', 'Rim', 48000, 72000, ['70 gsm Putih Cerah', '75 gsm Copy Paper', '80 gsm Premium', '100 gsm Presentasi', '80 gsm Warna Pastel']],
                ['Kertas HVS F4 Folio', 'Rim', 54000, 79000, ['70 gsm 500 Lembar', '75 gsm Legal', '80 gsm Premium', '70 gsm Arsip', '80 gsm Cetak Cepat']],
                ['Pulpen Gel Tinta Cair', 'Box', 28000, 95000, ['0.5mm Hitam Isi 12', '0.5mm Biru Isi 12', '0.7mm Hitam Isi 12', '0.38mm Halus Isi 12', '0.5mm Merah Isi 12']],
                ['Pulpen Ballpoint Kantor', 'Box', 18000, 62000, ['0.7mm Hitam Isi 12', '0.7mm Biru Isi 12', 'Retractable Isi 12', 'Grip Karet Isi 12', 'Semi-Gel Isi 12']],
                ['Spidol Whiteboard', 'Box', 65000, 145000, ['Hitam Isi 12 Refillable', 'Biru Isi 12', 'Merah Isi 12', 'Mix 4 Warna Isi 12', 'Chisel Tip Isi 12']],
                ['Spidol Permanen', 'Box', 58000, 130000, ['Hitam Round Tip Isi 12', 'Biru Isi 12', 'Merah Isi 12', 'Jumbo Chisel Isi 12', 'Fine Point Isi 12']],
                ['Pensil Kayu Grafit', 'Box', 32000, 78000, ['2B Ujian Isi 12', 'HB Kantor Isi 12', '2B Grip Segitiga Isi 12', 'Mekanik 0.5mm Isi 12', '2B + Penghapus Isi 12']],
                ['Map Ordner Arsip', 'Pcs', 26000, 58000, ['Folio 7cm Hitam', 'Folio 7cm Biru', 'Folio 5cm Merah', 'A4 7cm Abu-abu', 'Folio 7cm Hijau']],
                ['Map Snelhecter Plastik', 'Pack', 32000, 85000, ['Folio Isi 12 Biru', 'Folio Isi 12 Transparan', 'A4 Isi 12 Mix Warna', 'Business File Isi 12', 'Spring File Isi 12']],
                ['Stapler Meja Kantor', 'Unit', 18000, 185000, ['HD-10 Mini', 'HD-50 Sedang', 'Heavy Duty 100 Lembar', 'Flat Clinch HD-10', 'Long Arm Jilid']],
                ['Isi Staples Baja', 'Box', 22000, 68000, ['No. 10 (1 Pack 20 Box)', 'No. 3 / 24/6 (10 Box)', '23/10 Heavy Duty', '23/13 Heavy Duty', 'No. 10 Anti Karat']],
                ['Sticky Notes Memo', 'Pack', 24000, 89000, ['76x76mm Kuning 12 Pad', '76x76mm Neon 5 Warna', 'Page Marker Index', '76x127mm Bergaris', 'Cube 400 Lembar']],
                ['Binder Clip Penjepit', 'Box', 14000, 52000, ['No. 107 (19mm) Isi 12', 'No. 111 (25mm) Isi 12', 'No. 155 (32mm) Isi 12', 'No. 200 (41mm) Isi 12', 'No. 260 (51mm) Isi 12']],
                ['Buku Catatan Hardcover', 'Pcs', 22000, 95000, ['A5 100 Lembar Bergaris', 'B5 120 Lembar Spiral', 'Folio 200 Lembar Ekspedisi', 'Kwarto 100 Lembar', 'Agenda Kulit Sintetis']],
                ['Lakban Perekat Kardus', 'Pack', 45000, 120000, ['Bening 48mm x 90y (6 Roll)', 'Coklat 48mm x 90y (6 Roll)', 'Masking Tape 24mm (6 Roll)', 'Double Tape Foam (6 Roll)', 'Fragile Merah 48mm (6 Roll)']],
                ['Kalkulator Meja', 'Unit', 75000, 315000, ['12 Digit Dual Power', '14 Digit Check & Correct', '16 Digit Akuntansi', 'Scientific 240 Fungsi', '12 Digit Layar Besar']],
                ['Amplop Kertas Kantor', 'Box', 25000, 74000, ['Putih 90 Polos Isi 100', 'Putih 110 Lem Isi 100', 'Coklat Folio Tali Isi 50', 'Coklat Kabinet Isi 100', 'A4 Seal Perekat Isi 50']],
                ['Gunting & Cutter', 'Box', 42000, 135000, ['Gunting Stainless 8 Inch (6 Pcs)', 'Cutter Besar L-500 (12 Pcs)', 'Isi Pisau Cutter L-150 (10 Tube)', 'Gunting Kantor 6.5 Inch (12 Pcs)', 'Cutter Kecil A-300 (12 Pcs)']],
                ['Tinta Printer Botol', 'Pcs', 78000, 165000, ['Hitam 70ml Original', 'Cyan 70ml Original', 'Magenta 70ml Original', 'Yellow 70ml Original', 'Pigment Black 127ml']],
                ['Correction Tape Roll', 'Box', 48000, 115000, ['5mm x 12m Isi 12', '5mm x 8m Mini Isi 12', 'Refillable 5mm x 10m', 'Pastel Series Isi 12', 'Smooth Dry Isi 12']],
            ],
            'brands'  => ['Sinar Dunia', 'PaperOne', 'Joyko', 'Kenko', 'Snowman', 'Faber-Castell', 'Pilot', 'Bantex', 'Standard', 'Deli', 'Casio', '3M Post-it', 'Daimaru', 'Epson'],
            'notes'   => [
                'Kebutuhan rutin administrasi & perkantoran',
                'Tersedia pembelian grosir & satuan',
                'Kualitas standar pengadaan PT ABC',
                'Simpan di tempat kering suhu ruang',
                'Produk resmi & bergaransi keaslian',
                'Fast-moving item operasional harian',
            ],
        ],
    ];

    $records = [];
    $baseTimestamp = strtotime('2026-01-01 08:00:00');
    $serial = 0;

    foreach ($catalog as $kategori => $cfg) {
        $items  = $cfg['items'];
        $brands = $cfg['brands'];
        $notes  = $cfg['notes'];
        $prefix = $cfg['prefix'];
        $gudang = $cfg['gudang'];
        $count  = $cfg['count'];

        for ($i = 1; $i <= $count; $i++) {
            $serial++;
            $itemIdx = ($i - 1) % count($items);
            [$baseName, $satuan, $minPrice, $maxPrice, $variants] = $items[$itemIdx];

            $variant = $variants[mt_rand(0, count($variants) - 1)];
            $brand   = $brands[mt_rand(0, count($brands) - 1)];
            $seri    = 'Seri ' . chr(65 + (($i + mt_rand(0, 5)) % 26)) . mt_rand(10, 99);

            // Harga dibulatkan ke kelipatan Rp 1.000 agar rapi
            $rawPrice = mt_rand($minPrice, $maxPrice);
            $harga    = (int) (round($rawPrice / 1000) * 1000);

            // Stok realistis sesuai kategori
            if ($kategori === 'Elektronik') {
                $stok = mt_rand(5, 120);
            } elseif ($kategori === 'Pecah Belah') {
                $stok = mt_rand(15, 250);
            } else {
                $stok = mt_rand(25, 500);
            }

            $rak    = sprintf('%02d', mt_rand(1, 20));
            $zona   = chr(65 + mt_rand(0, 3));
            $lokasi = "{$gudang} - Rak {$rak}{$zona}";
            $note   = $notes[mt_rand(0, count($notes) - 1)];

            $kode = sprintf('%s-%04d', $prefix, $i);
            $nama = "{$baseName} {$brand} {$variant} ({$seri})";

            // Distribusi tanggal masuk sepanjang tahun 2026
            $ts = $baseTimestamp + ($serial * 30500) + mt_rand(0, 7200);
            $createdAt = date('Y-m-d H:i:s', $ts);

            $records[] = [
                'kode_barang'   => $kode,
                'nama_barang'   => $nama,
                'kategori'      => $kategori,
                'stok'          => $stok,
                'satuan'        => $satuan,
                'harga'         => $harga,
                'lokasi_gudang' => $lokasi,
                'keterangan'    => $note,
                'created_at'    => $createdAt,
            ];
        }
    }

    // Acak urutan insert supaya di halaman pertama langsung terlihat variasi semua kategori
    shuffle($records);

    return $records;
}

function writeMysqlSqlDump(array $records, string $targetPath): void
{
    $lines = [];
    $lines[] = "-- =====================================================================";
    $lines[] = "-- Dump SQL Lengkap (Skema + 1.000 Data Dummy): Sistem Big Data Barang PT ABC";
    $lines[] = "-- Siap langsung di-Import di phpMyAdmin (XAMPP / InfinityFree / Alwaysdata)";
    $lines[] = "-- Kategori: Elektronik (380), Pecah Belah (290), ATK (330) = 1.000 Data";
    $lines[] = "-- =====================================================================";
    $lines[] = "";
    $lines[] = "SET NAMES utf8mb4;";
    $lines[] = "SET time_zone = '+07:00';";
    $lines[] = "";
    $lines[] = "DROP TABLE IF EXISTS `barang`;";
    $lines[] = "";
    $lines[] = "CREATE TABLE `barang` (";
    $lines[] = "  `id` INT UNSIGNED NOT NULL AUTO_INCREMENT,";
    $lines[] = "  `kode_barang` VARCHAR(25) NOT NULL,";
    $lines[] = "  `nama_barang` VARCHAR(150) NOT NULL,";
    $lines[] = "  `kategori` ENUM('Elektronik', 'Pecah Belah', 'ATK') NOT NULL,";
    $lines[] = "  `stok` INT UNSIGNED NOT NULL DEFAULT 0,";
    $lines[] = "  `satuan` VARCHAR(30) NOT NULL DEFAULT 'Unit',";
    $lines[] = "  `harga` BIGINT UNSIGNED NOT NULL DEFAULT 0,";
    $lines[] = "  `lokasi_gudang` VARCHAR(60) NOT NULL DEFAULT 'Gudang A - Rak 01',";
    $lines[] = "  `keterangan` VARCHAR(255) DEFAULT NULL,";
    $lines[] = "  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,";
    $lines[] = "  PRIMARY KEY (`id`),";
    $lines[] = "  UNIQUE KEY `uq_barang_kode` (`kode_barang`),";
    $lines[] = "  KEY `idx_barang_kategori` (`kategori`),";
    $lines[] = "  KEY `idx_barang_nama` (`nama_barang`),";
    $lines[] = "  KEY `idx_barang_gudang` (`lokasi_gudang`)";
    $lines[] = ") ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
    $lines[] = "";

    $escape = function (string $val): string {
        return "'" . str_replace(["\\", "'"], ["\\\\", "''"], $val) . "'";
    };

    $chunks = array_chunk($records, 100);
    foreach ($chunks as $chunkIdx => $chunk) {
        $lines[] = "-- Batch " . ($chunkIdx + 1) . " (" . count($chunk) . " data)";
        $lines[] = "INSERT INTO `barang` (`kode_barang`, `nama_barang`, `kategori`, `stok`, `satuan`, `harga`, `lokasi_gudang`, `keterangan`, `created_at`) VALUES";
        $valueRows = [];
        foreach ($chunk as $r) {
            $valueRows[] = sprintf(
                "  (%s, %s, %s, %d, %s, %d, %s, %s, %s)",
                $escape($r['kode_barang']),
                $escape($r['nama_barang']),
                $escape($r['kategori']),
                $r['stok'],
                $escape($r['satuan']),
                $r['harga'],
                $escape($r['lokasi_gudang']),
                $escape($r['keterangan']),
                $escape($r['created_at'])
            );
        }
        $lines[] = implode(",\n", $valueRows) . ";";
        $lines[] = "";
    }

    file_put_contents($targetPath, implode("\n", $lines));
}

function seedDatabase(PDO $pdo, string $driver, array $records, bool $reset = true): int
{
    if ($driver === 'mysql') {
        Database::ensureMysqlSchema($pdo);
        if ($reset) {
            $pdo->exec('TRUNCATE TABLE barang');
        }
    } else {
        Database::ensureSqliteSchema($pdo);
        if ($reset) {
            $pdo->exec('DELETE FROM barang');
            $pdo->exec("DELETE FROM sqlite_sequence WHERE name='barang'");
        }
    }

    $pdo->beginTransaction();
    try {
        $stmt = $pdo->prepare("
            INSERT INTO barang (kode_barang, nama_barang, kategori, stok, satuan, harga, lokasi_gudang, keterangan, created_at)
            VALUES (:kode_barang, :nama_barang, :kategori, :stok, :satuan, :harga, :lokasi_gudang, :keterangan, :created_at)
        ");

        foreach ($records as $r) {
            $stmt->execute([
                ':kode_barang'   => $r['kode_barang'],
                ':nama_barang'   => $r['nama_barang'],
                ':kategori'      => $r['kategori'],
                ':stok'          => $r['stok'],
                ':satuan'        => $r['satuan'],
                ':harga'         => $r['harga'],
                ':lokasi_gudang' => $r['lokasi_gudang'],
                ':keterangan'    => $r['keterangan'],
                ':created_at'    => $r['created_at'],
            ]);
        }

        $pdo->commit();
        return count($records);
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

// Eksekusi jika dipanggil langsung via CLI
if (PHP_SAPI === 'cli' && realpath($_SERVER['SCRIPT_FILENAME'] ?? '') === __FILE__) {
    $onlySql = in_array('--sql', $argv ?? [], true);
    $records = buildDummyRecords();
    $sqlPath = __DIR__ . DIRECTORY_SEPARATOR . 'pt_abc_1000_data.sql';

    writeMysqlSqlDump($records, $sqlPath);
    echo "[OK] File SQL MySQL (1.000 data) berhasil dibuat: {$sqlPath}\n";

    if (!$onlySql) {
        $pdo = Database::getConnection();
        $driver = Database::getActiveDriver();
        $inserted = seedDatabase($pdo, $driver, $records, true);
        echo "[OK] Database ({$driver}) berhasil diisi {$inserted} data dummy.\n";

        $rekap = $pdo->query("SELECT kategori, COUNT(*) AS jumlah FROM barang GROUP BY kategori ORDER BY kategori")->fetchAll();
        foreach ($rekap as $row) {
            echo "     - {$row['kategori']}: {$row['jumlah']} data\n";
        }
    }
}
