<?php
require_once __DIR__ . '/config/database.php';

$driver = 'auto';
$dbReady = true;
$initError = '';

try {
    $pdo = Database::getConnection();
    $driver = Database::getActiveDriver();
} catch (Throwable $e) {
    $dbReady = false;
    $initError = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Big Data Barang PT ABC</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
</head>
<body>
    <!-- Top Bar -->
    <header class="topbar">
        <div class="container topbar-inner">
            <div class="brand">
                <div class="brand-logo" aria-hidden="true">ABC</div>
                <div>
                    <h1 class="brand-title">Sistem Big Data Barang PT ABC</h1>
                    <p class="brand-subtitle">Manajemen Data Inventaris, REST API &amp; Analitik Kategori Berbasis Web</p>
                </div>
            </div>
            <div class="topbar-actions">
                <span class="db-badge" id="dbDriverBadge" title="Database aktif saat ini">
                    <span class="status-dot"></span>
                    <span id="dbDriverText"><?= htmlspecialchars(strtoupper($driver)) ?></span>
                </span>
                <a href="api/barang.php" target="_blank" rel="noopener" class="btn btn-outline">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="16 18 22 12 16 6"></polyline><polyline points="8 6 2 12 8 18"></polyline></svg>
                    Akses API JSON
                </a>
                <a href="#form-tambah-section" class="btn btn-primary" id="btnGoTambah">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"></line><line x1="5" y1="12" x2="19" y2="12"></line></svg>
                    Tambah Barang
                </a>
            </div>
        </div>
    </header>

    <main class="container main-content">
        <?php if (!$dbReady): ?>
            <div class="alert-banner error">
                <div>
                    <strong>Koneksi database gagal:</strong> <?= htmlspecialchars($initError) ?>.
                    Silakan periksa <code>config/config.php</code> atau buka <a href="setup.php">halaman setup database</a>.
                </div>
            </div>
        <?php endif; ?>

        <!-- Section 1: KPI Summary Cards -->
        <section class="section-block" aria-label="Ringkasan Total Barang">
            <div class="kpi-grid">
                <article class="kpi-card kpi-total" data-filter="">
                    <div class="kpi-top">
                        <span class="kpi-label">Total Data Barang</span>
                        <span class="kpi-icon total">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path><polyline points="3.27 6.96 12 12.01 20.73 6.96"></polyline><line x1="12" y1="22.08" x2="12" y2="12"></line></svg>
                        </span>
                    </div>
                    <div class="kpi-value" id="kpiTotalBarang">—</div>
                    <div class="kpi-meta">
                        <span id="kpiTotalStok">Total stok: —</span>
                        <span class="meta-sep">•</span>
                        <span id="kpiTotalNilai">Nilai aset: —</span>
                    </div>
                </article>

                <article class="kpi-card kpi-clickable" data-filter="Elektronik" title="Klik untuk filter kategori Elektronik">
                    <div class="kpi-top">
                        <span class="kpi-label">Elektronik</span>
                        <span class="kpi-icon elektronik">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="3" width="20" height="14" rx="2" ry="2"></rect><line x1="8" y1="21" x2="16" y2="21"></line><line x1="12" y1="17" x2="12" y2="21"></line></svg>
                        </span>
                    </div>
                    <div class="kpi-value-row">
                        <span class="kpi-value" id="kpiElektronik">—</span>
                        <span class="kpi-pct badge-elektronik" id="pctElektronik">0%</span>
                    </div>
                    <div class="kpi-bar"><div class="kpi-bar-fill elektronik" id="barElektronik" style="width: 0%"></div></div>
                    <div class="kpi-meta" id="stokElektronik">Stok: — unit</div>
                </article>

                <article class="kpi-card kpi-clickable" data-filter="Pecah Belah" title="Klik untuk filter kategori Pecah Belah">
                    <div class="kpi-top">
                        <span class="kpi-label">Pecah Belah</span>
                        <span class="kpi-icon pecah-belah">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M8 22h8"></path><path d="M12 15v7"></path><path d="M5 3h14l-1.5 7.5a5.5 5.5 0 0 1-11 0L5 3z"></path></svg>
                        </span>
                    </div>
                    <div class="kpi-value-row">
                        <span class="kpi-value" id="kpiPecahBelah">—</span>
                        <span class="kpi-pct badge-pecah-belah" id="pctPecahBelah">0%</span>
                    </div>
                    <div class="kpi-bar"><div class="kpi-bar-fill pecah-belah" id="barPecahBelah" style="width: 0%"></div></div>
                    <div class="kpi-meta" id="stokPecahBelah">Stok: — unit</div>
                </article>

                <article class="kpi-card kpi-clickable" data-filter="ATK" title="Klik untuk filter kategori ATK">
                    <div class="kpi-top">
                        <span class="kpi-label">ATK</span>
                        <span class="kpi-icon atk">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 19l7-7 3 3-7 7-3-3z"></path><path d="M18 13l-1.5-7.5L2 2l3.5 14.5L13 18l5-5z"></path><path d="M2 2l7.586 7.586"></path></svg>
                        </span>
                    </div>
                    <div class="kpi-value-row">
                        <span class="kpi-value" id="kpiATK">—</span>
                        <span class="kpi-pct badge-atk" id="pctATK">0%</span>
                    </div>
                    <div class="kpi-bar"><div class="kpi-bar-fill atk" id="barATK" style="width: 0%"></div></div>
                    <div class="kpi-meta" id="stokATK">Stok: — unit</div>
                </article>
            </div>
        </section>

        <!-- Section 2: Grafik Rekap Jumlah Barang per Kategori -->
        <section class="section-block" aria-label="Grafik Rekapitulasi per Kategori">
            <div class="analytics-grid">
                <div class="panel">
                    <div class="panel-header">
                        <div>
                            <h2 class="panel-title">Grafik Jumlah Barang Rekap per Kategori</h2>
                            <p class="panel-desc">Visualisasi distribusi big data barang PT ABC berdasarkan 3 kategori utama</p>
                        </div>
                        <div class="segmented" role="group" aria-label="Mode Grafik">
                            <button type="button" class="seg-btn active" data-chart-metric="jumlah_item">Jumlah Data</button>
                            <button type="button" class="seg-btn" data-chart-metric="total_stok">Total Stok</button>
                        </div>
                    </div>
                    <div class="chart-wrap bar-wrap">
                        <canvas id="barChartKategori"></canvas>
                    </div>
                </div>

                <div class="panel">
                    <div class="panel-header">
                        <div>
                            <h2 class="panel-title">Proporsi &amp; Rekap Kategori</h2>
                            <p class="panel-desc">Persentase dan ringkasan aset setiap kategori</p>
                        </div>
                    </div>
                    <div class="chart-wrap donut-wrap">
                        <canvas id="doughnutChartKategori"></canvas>
                    </div>
                    <div class="rekap-table-wrap">
                        <table class="mini-table">
                            <thead>
                                <tr>
                                    <th>Kategori</th>
                                    <th class="num">Data</th>
                                    <th class="num">Stok</th>
                                    <th class="num">Porsi</th>
                                </tr>
                            </thead>
                            <tbody id="rekapTableBody">
                                <tr><td colspan="4" class="empty-cell">Memuat rekap...</td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>

        <!-- Section 3: View Data Barang (Paging per 10 Data & Pencarian) -->
        <section class="section-block" id="data-barang-section" aria-label="View Data Barang">
            <div class="panel">
                <div class="panel-header wrap-header">
                    <div>
                        <h2 class="panel-title">View Data Barang PT ABC</h2>
                        <p class="panel-desc">Ditampilkan menggunakan server-side paging <strong>10 data per halaman</strong> dengan pencarian instan</p>
                    </div>
                    <div class="table-meta-pill" id="tableStatusPill">Memuat data...</div>
                </div>

                <!-- Toolbar Pencarian & Filter -->
                <div class="toolbar">
                    <div class="search-box">
                        <svg class="search-icon" width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>
                        <input
                            type="search"
                            id="searchInput"
                            placeholder="Cari kode barang, nama barang, kategori, lokasi gudang..."
                            autocomplete="off"
                            aria-label="Cari data barang"
                        >
                        <button type="button" id="btnClearSearch" class="clear-btn hidden" title="Hapus pencarian" aria-label="Hapus pencarian">&times;</button>
                    </div>

                    <div class="filter-pills" role="group" aria-label="Filter Kategori">
                        <button type="button" class="pill active" data-kategori="">Semua</button>
                        <button type="button" class="pill" data-kategori="Elektronik">Elektronik</button>
                        <button type="button" class="pill" data-kategori="Pecah Belah">Pecah Belah</button>
                        <button type="button" class="pill" data-kategori="ATK">ATK</button>
                    </div>

                    <div class="sort-wrap">
                        <label for="sortSelect" class="sr-only">Urutkan</label>
                        <select id="sortSelect" aria-label="Urutkan data">
                            <option value="id:desc">Urut: Terbaru</option>
                            <option value="id:asc">Urut: Terlama (ID)</option>
                            <option value="nama_barang:asc">Nama Barang (A–Z)</option>
                            <option value="kode_barang:asc">Kode Barang (A–Z)</option>
                            <option value="stok:desc">Stok Tertinggi</option>
                            <option value="harga:desc">Harga Tertinggi</option>
                            <option value="harga:asc">Harga Terendah</option>
                        </select>
                    </div>
                </div>

                <!-- Tabel Data -->
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th class="col-no">No</th>
                                <th>Kode</th>
                                <th>Nama Barang &amp; Keterangan</th>
                                <th>Kategori</th>
                                <th class="num">Stok</th>
                                <th class="num">Harga Satuan</th>
                                <th>Lokasi Gudang</th>
                                <th>Tanggal Input</th>
                            </tr>
                        </thead>
                        <tbody id="barangTableBody">
                            <tr><td colspan="8" class="empty-cell">Memuat data barang PT ABC...</td></tr>
                        </tbody>
                    </table>
                </div>

                <!-- Paging per 10 Data -->
                <div class="pagination-bar">
                    <div class="paging-info" id="pagingInfo">Menampilkan 0–0 dari 0 data</div>
                    <nav class="paging-controls" id="pagingControls" aria-label="Navigasi halaman data barang"></nav>
                    <form class="jump-form" id="jumpPageForm">
                        <label for="jumpPageInput">Halaman:</label>
                        <input type="number" id="jumpPageInput" min="1" value="1" aria-label="Lompat ke halaman">
                        <button type="submit" class="btn btn-sm btn-outline">Buka</button>
                    </form>
                </div>
            </div>
        </section>

        <!-- Section 4: Form Tambah Data Barang PT ABC -->
        <section class="section-block" id="form-tambah-section" aria-label="Form Tambah Data Barang">
            <div class="panel">
                <div class="panel-header">
                    <div>
                        <h2 class="panel-title">Form Tambah Data Barang PT ABC</h2>
                        <p class="panel-desc">Tambahkan record barang baru ke sistem — total data, tabel, dan grafik kategori akan langsung diperbarui</p>
                    </div>
                </div>

                <div id="formFeedback" class="form-feedback hidden" role="status" aria-live="polite"></div>

                <form id="formTambahBarang" class="barang-form" novalidate>
                    <div class="form-grid">
                        <div class="form-group">
                            <label for="inputNama">Nama Barang <span class="req">*</span></label>
                            <input type="text" id="inputNama" name="nama_barang" placeholder="Contoh: Monitor LED LG 27 Inch 4K IPS" required maxlength="150">
                            <small class="field-error" data-error-for="nama_barang"></small>
                        </div>

                        <div class="form-group">
                            <label for="inputKategori">Kategori Barang <span class="req">*</span></label>
                            <select id="inputKategori" name="kategori" required>
                                <option value="">-- Pilih Kategori --</option>
                                <option value="Elektronik">Elektronik</option>
                                <option value="Pecah Belah">Pecah Belah</option>
                                <option value="ATK">ATK</option>
                            </select>
                            <small class="field-error" data-error-for="kategori"></small>
                        </div>

                        <div class="form-group">
                            <label for="inputKode">Kode Barang <span class="opt">(Opsional, otomatis jika kosong)</span></label>
                            <input type="text" id="inputKode" name="kode_barang" placeholder="Otomatis mis. ELK-0381" maxlength="25">
                            <small class="field-error" data-error-for="kode_barang"></small>
                        </div>

                        <div class="form-group">
                            <label for="inputStok">Jumlah Stok <span class="req">*</span></label>
                            <input type="number" id="inputStok" name="stok" min="0" step="1" placeholder="Contoh: 50" required>
                            <small class="field-error" data-error-for="stok"></small>
                        </div>

                        <div class="form-group">
                            <label for="inputSatuan">Satuan <span class="req">*</span></label>
                            <select id="inputSatuan" name="satuan" required>
                                <option value="Unit">Unit</option>
                                <option value="Pcs">Pcs</option>
                                <option value="Set">Set</option>
                                <option value="Box">Box</option>
                                <option value="Rim">Rim</option>
                                <option value="Pack">Pack</option>
                                <option value="Lusin">Lusin</option>
                            </select>
                            <small class="field-error" data-error-for="satuan"></small>
                        </div>

                        <div class="form-group">
                            <label for="inputHarga">Harga Satuan (Rp) <span class="req">*</span></label>
                            <input type="number" id="inputHarga" name="harga" min="0" step="500" placeholder="Contoh: 3500000" required>
                            <small class="field-error" data-error-for="harga"></small>
                        </div>

                        <div class="form-group">
                            <label for="inputLokasi">Lokasi Gudang</label>
                            <input type="text" id="inputLokasi" name="lokasi_gudang" placeholder="Contoh: Gudang A - Rak 04B" maxlength="60">
                            <small class="field-error" data-error-for="lokasi_gudang"></small>
                        </div>

                        <div class="form-group">
                            <label for="inputKeterangan">Keterangan / Spesifikasi</label>
                            <input type="text" id="inputKeterangan" name="keterangan" placeholder="Contoh: Garansi resmi 2 tahun / Packing fragile" maxlength="255">
                            <small class="field-error" data-error-for="keterangan"></small>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary" id="btnSubmitBarang">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg>
                            Simpan Data Barang
                        </button>
                        <button type="reset" class="btn btn-outline" id="btnResetForm">Reset Form</button>
                    </div>
                </form>
            </div>
        </section>

        <!-- Section 5: Eksplorasi & Akses API lewat Browser -->
        <section class="section-block" id="api-section" aria-label="Dokumentasi & Uji API">
            <div class="panel">
                <div class="panel-header wrap-header">
                    <div>
                        <h2 class="panel-title">Akses REST API Barang PT ABC lewat Browser</h2>
                        <p class="panel-desc">Klik endpoint di bawah untuk membuka respon JSON langsung di tab browser atau pratinjau cepat</p>
                    </div>
                    <a href="setup.php" class="btn btn-sm btn-outline">Status &amp; Setup Database</a>
                </div>

                <div class="api-list" id="apiEndpointList">
                    <div class="api-item">
                        <span class="method-badge get">GET</span>
                        <code class="api-url" data-path="api/barang.php">api/barang.php</code>
                        <span class="api-desc">Menampilkan 10 data barang halaman 1 + metadata &amp; rekap</span>
                        <div class="api-btns">
                            <button type="button" class="btn btn-xs btn-outline btn-preview-api" data-path="api/barang.php">Preview</button>
                            <a href="api/barang.php" target="_blank" rel="noopener" class="btn btn-xs btn-primary">Buka di Browser</a>
                        </div>
                    </div>
                    <div class="api-item">
                        <span class="method-badge get">GET</span>
                        <code class="api-url" data-path="api/barang.php?page=2&limit=10">api/barang.php?page=2&amp;limit=10</code>
                        <span class="api-desc">Paging halaman ke-2 (10 data berikutnya)</span>
                        <div class="api-btns">
                            <button type="button" class="btn btn-xs btn-outline btn-preview-api" data-path="api/barang.php?page=2&limit=10">Preview</button>
                            <a href="api/barang.php?page=2&limit=10" target="_blank" rel="noopener" class="btn btn-xs btn-primary">Buka di Browser</a>
                        </div>
                    </div>
                    <div class="api-item">
                        <span class="method-badge get">GET</span>
                        <code class="api-url" data-path="api/barang.php?search=Laptop">api/barang.php?search=Laptop</code>
                        <span class="api-desc">Pencarian barang berdasarkan kata kunci lewat API</span>
                        <div class="api-btns">
                            <button type="button" class="btn btn-xs btn-outline btn-preview-api" data-path="api/barang.php?search=Laptop">Preview</button>
                            <a href="api/barang.php?search=Laptop" target="_blank" rel="noopener" class="btn btn-xs btn-primary">Buka di Browser</a>
                        </div>
                    </div>
                    <div class="api-item">
                        <span class="method-badge get">GET</span>
                        <code class="api-url" data-path="api/barang.php?kategori=Pecah+Belah">api/barang.php?kategori=Pecah+Belah</code>
                        <span class="api-desc">Filter data berdasarkan kategori (Elektronik / Pecah Belah / ATK)</span>
                        <div class="api-btns">
                            <button type="button" class="btn btn-xs btn-outline btn-preview-api" data-path="api/barang.php?kategori=Pecah+Belah">Preview</button>
                            <a href="api/barang.php?kategori=Pecah+Belah" target="_blank" rel="noopener" class="btn btn-xs btn-primary">Buka di Browser</a>
                        </div>
                    </div>
                    <div class="api-item">
                        <span class="method-badge get">GET</span>
                        <code class="api-url" data-path="api/rekap.php">api/rekap.php</code>
                        <span class="api-desc">Ringkasan total barang, stok, dan rekap per kategori</span>
                        <div class="api-btns">
                            <button type="button" class="btn btn-xs btn-outline btn-preview-api" data-path="api/rekap.php">Preview</button>
                            <a href="api/rekap.php" target="_blank" rel="noopener" class="btn btn-xs btn-primary">Buka di Browser</a>
                        </div>
                    </div>
                </div>

                <div class="json-preview-box hidden" id="jsonPreviewBox">
                    <div class="json-preview-header">
                        <span id="jsonPreviewTitle">Respon JSON</span>
                        <button type="button" class="btn btn-xs btn-outline" id="btnClosePreview">Tutup</button>
                    </div>
                    <pre id="jsonPreviewContent"></pre>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container footer-inner">
            <span>&copy; <?= date('Y') ?> <strong>PT ABC</strong> — Sistem Big Data Barang Berbasis Web</span>
            <span>Kategori: Elektronik • Pecah Belah • ATK</span>
        </div>
    </footer>

    <!-- Toast Notification -->
    <div id="toast" class="toast hidden" role="status" aria-live="polite"></div>

    <script src="assets/js/app.js"></script>
</body>
</html>
