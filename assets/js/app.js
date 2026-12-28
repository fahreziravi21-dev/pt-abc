/**
 * Frontend Controller - Sistem Big Data Barang PT ABC
 * Mengkonsumsi REST API /api/barang.php (Paging 10 data, Pencarian, Grafik, Form Tambah)
 */
(() => {
    const state = {
        page: 1,
        limit: 10,
        search: '',
        kategori: '',
        sort: 'id',
        order: 'desc',
        totalPages: 1,
        chartMetric: 'jumlah_item',
        lastSummary: null,
    };

    let barChart = null;
    let doughnutChart = null;
    let searchTimer = null;
    let toastTimer = null;

    const COLORS = {
        'Elektronik': { main: '#2563eb', soft: 'rgba(37, 99, 235, 0.85)', badge: 'badge-elektronik' },
        'Pecah Belah': { main: '#d97706', soft: 'rgba(217, 119, 6, 0.85)', badge: 'badge-pecah-belah' },
        'ATK': { main: '#059669', soft: 'rgba(5, 150, 105, 0.85)', badge: 'badge-atk' },
    };

    const $ = (sel) => document.querySelector(sel);
    const $$ = (sel) => Array.from(document.querySelectorAll(sel));

    const fmtNumber = (n) => new Intl.NumberFormat('id-ID').format(Number(n) || 0);

    const fmtRupiah = (n) => {
        const val = Number(n) || 0;
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(val);
    };

    const fmtRupiahCompact = (n) => {
        const val = Number(n) || 0;
        if (val >= 1_000_000_000) {
            return 'Rp ' + (val / 1_000_000_000).toLocaleString('id-ID', { maximumFractionDigits: 2 }) + ' M';
        }
        if (val >= 1_000_000) {
            return 'Rp ' + (val / 1_000_000).toLocaleString('id-ID', { maximumFractionDigits: 1 }) + ' Jt';
        }
        return fmtRupiah(val);
    };

    const escapeHtml = (str) =>
        String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');

    const highlightText = (text, query) => {
        const safe = escapeHtml(text);
        if (!query) return safe;
        const escapedQuery = query.replace(/[.*+?^${}()|[\]\\]/g, '\\$&');
        const re = new RegExp(`(${escapedQuery})`, 'gi');
        return safe.replace(re, '<mark class="hl">$1</mark>');
    };

    const showToast = (message, type = 'success') => {
        const toast = $('#toast');
        toast.textContent = message;
        toast.className = `toast ${type}`;
        clearTimeout(toastTimer);
        toastTimer = setTimeout(() => {
            toast.classList.add('hidden');
        }, 4200);
    };

    async function loadBarang() {
        const params = new URLSearchParams({
            page: String(state.page),
            limit: String(state.limit),
            sort: state.sort,
            order: state.order,
        });
        if (state.search) params.set('search', state.search);
        if (state.kategori) params.set('kategori', state.kategori);

        const tbody = $('#barangTableBody');
        tbody.innerHTML = '<tr><td colspan="8" class="empty-cell">Memuat data barang dari API...</td></tr>';

        try {
            const res = await fetch(`api/barang.php?${params.toString()}`, {
                headers: { Accept: 'application/json' },
            });
            const json = await res.json();

            if (!res.ok || json.status !== 'success') {
                throw new Error(json.message || 'Gagal memuat data dari API');
            }

            state.page = json.meta.page;
            state.totalPages = json.meta.total_pages;
            state.lastSummary = json.summary;

            updateDriverBadge(json.meta.database_driver);
            renderSummary(json.summary);
            renderCharts(json.summary);
            renderTable(json.data, json.meta);
            renderPagination(json.meta);
        } catch (err) {
            tbody.innerHTML = `<tr><td colspan="8" class="empty-cell">Gagal memuat data: ${escapeHtml(err.message)}</td></tr>`;
            showToast(err.message, 'error');
        }
    }

    function updateDriverBadge(driver) {
        if (!driver) return;
        const label = driver === 'mysql' ? 'MySQL' : 'SQLite Lokal';
        $('#dbDriverText').textContent = label;
    }

    function renderSummary(summary) {
        $('#kpiTotalBarang').textContent = fmtNumber(summary.total_barang);
        $('#kpiTotalStok').textContent = `Total stok: ${fmtNumber(summary.total_stok)}`;
        $('#kpiTotalNilai').textContent = `Nilai aset: ${fmtRupiahCompact(summary.total_nilai_aset)}`;

        const map = {};
        summary.rekap_kategori.forEach((r) => {
            map[r.kategori] = r;
        });

        const elk = map['Elektronik'] || { jumlah_item: 0, persentase: 0, total_stok: 0 };
        const pbl = map['Pecah Belah'] || { jumlah_item: 0, persentase: 0, total_stok: 0 };
        const atk = map['ATK'] || { jumlah_item: 0, persentase: 0, total_stok: 0 };

        $('#kpiElektronik').textContent = fmtNumber(elk.jumlah_item);
        $('#pctElektronik').textContent = `${elk.persentase}%`;
        $('#barElektronik').style.width = `${elk.persentase}%`;
        $('#stokElektronik').textContent = `Total stok: ${fmtNumber(elk.total_stok)} unit`;

        $('#kpiPecahBelah').textContent = fmtNumber(pbl.jumlah_item);
        $('#pctPecahBelah').textContent = `${pbl.persentase}%`;
        $('#barPecahBelah').style.width = `${pbl.persentase}%`;
        $('#stokPecahBelah').textContent = `Total stok: ${fmtNumber(pbl.total_stok)} unit`;

        $('#kpiATK').textContent = fmtNumber(atk.jumlah_item);
        $('#pctATK').textContent = `${atk.persentase}%`;
        $('#barATK').style.width = `${atk.persentase}%`;
        $('#stokATK').textContent = `Total stok: ${fmtNumber(atk.total_stok)} unit`;

        // Mini rekap table
        const tbody = $('#rekapTableBody');
        tbody.innerHTML = summary.rekap_kategori
            .map((r) => {
                const badgeClass = COLORS[r.kategori]?.badge || 'badge-elektronik';
                return `
                    <tr>
                        <td><span class="badge ${badgeClass}"><span class="badge-dot"></span>${escapeHtml(r.kategori)}</span></td>
                        <td class="num"><strong>${fmtNumber(r.jumlah_item)}</strong></td>
                        <td class="num">${fmtNumber(r.total_stok)}</td>
                        <td class="num">${r.persentase}%</td>
                    </tr>
                `;
            })
            .join('');
    }

    function renderCharts(summary) {
        if (typeof Chart === 'undefined' || !summary) return;

        const labels = summary.rekap_kategori.map((r) => r.kategori);
        const bgColors = labels.map((l) => COLORS[l]?.soft || '#2563eb');
        const borderColors = labels.map((l) => COLORS[l]?.main || '#2563eb');

        const isStok = state.chartMetric === 'total_stok';
        const barData = summary.rekap_kategori.map((r) => (isStok ? r.total_stok : r.jumlah_item));
        const barLabel = isStok ? 'Total Stok Barang' : 'Jumlah Jenis Barang';

        const barCtx = $('#barChartKategori').getContext('2d');
        if (barChart) {
            barChart.data.labels = labels;
            barChart.data.datasets[0].label = barLabel;
            barChart.data.datasets[0].data = barData;
            barChart.data.datasets[0].backgroundColor = bgColors;
            barChart.data.datasets[0].borderColor = borderColors;
            barChart.update();
        } else {
            barChart = new Chart(barCtx, {
                type: 'bar',
                data: {
                    labels,
                    datasets: [
                        {
                            label: barLabel,
                            data: barData,
                            backgroundColor: bgColors,
                            borderColor: borderColors,
                            borderWidth: 1.5,
                            borderRadius: 10,
                            maxBarThickness: 72,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: (ctx) => {
                                    const suffix = state.chartMetric === 'total_stok' ? ' unit stok' : ' data barang';
                                    return ` ${fmtNumber(ctx.parsed.y)}${suffix}`;
                                },
                            },
                        },
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: { font: { family: 'Plus Jakarta Sans', weight: '600', size: 12 }, color: '#334155' },
                        },
                        y: {
                            beginAtZero: true,
                            grid: { color: '#eef2f7' },
                            ticks: {
                                color: '#64748b',
                                callback: (v) => fmtNumber(v),
                            },
                        },
                    },
                },
            });
        }

        const donutData = summary.rekap_kategori.map((r) => r.jumlah_item);
        const donutCtx = $('#doughnutChartKategori').getContext('2d');
        if (doughnutChart) {
            doughnutChart.data.labels = labels;
            doughnutChart.data.datasets[0].data = donutData;
            doughnutChart.update();
        } else {
            doughnutChart = new Chart(donutCtx, {
                type: 'doughnut',
                data: {
                    labels,
                    datasets: [
                        {
                            data: donutData,
                            backgroundColor: bgColors,
                            borderColor: '#ffffff',
                            borderWidth: 3,
                            hoverOffset: 6,
                        },
                    ],
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '64%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                usePointStyle: true,
                                padding: 14,
                                font: { family: 'Plus Jakarta Sans', size: 11.5, weight: '600' },
                                color: '#334155',
                            },
                        },
                        tooltip: {
                            backgroundColor: '#0f172a',
                            padding: 10,
                            cornerRadius: 8,
                            callbacks: {
                                label: (ctx) => {
                                    const total = ctx.dataset.data.reduce((a, b) => a + b, 0);
                                    const pct = total > 0 ? ((ctx.parsed / total) * 100).toFixed(1) : '0.0';
                                    return ` ${ctx.label}: ${fmtNumber(ctx.parsed)} data (${pct}%)`;
                                },
                            },
                        },
                    },
                },
            });
        }
    }

    function renderTable(rows, meta) {
        const tbody = $('#barangTableBody');
        const pillText =
            meta.search || meta.kategori
                ? `Ditemukan ${fmtNumber(meta.total_filtered)} data (${meta.response_time_ms} ms)`
                : `Total ${fmtNumber(meta.total_filtered)} data • ${meta.response_time_ms} ms`;
        $('#tableStatusPill').textContent = pillText;

        if (!rows || rows.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="8" class="empty-cell">
                        Tidak ditemukan data barang yang cocok${meta.search ? ` untuk kata kunci "<strong>${escapeHtml(meta.search)}</strong>"` : ''}.
                    </td>
                </tr>
            `;
            return;
        }

        const startNo = (meta.page - 1) * meta.per_page;

        tbody.innerHTML = rows
            .map((item, idx) => {
                const badgeClass = COLORS[item.kategori]?.badge || 'badge-elektronik';
                return `
                    <tr>
                        <td class="col-no">${fmtNumber(startNo + idx + 1)}</td>
                        <td><span class="kode-chip">${highlightText(item.kode_barang, meta.search)}</span></td>
                        <td>
                            <span class="item-name">${highlightText(item.nama_barang, meta.search)}</span>
                            ${item.keterangan ? `<span class="item-note">${highlightText(item.keterangan, meta.search)}</span>` : ''}
                        </td>
                        <td><span class="badge ${badgeClass}"><span class="badge-dot"></span>${escapeHtml(item.kategori)}</span></td>
                        <td class="num"><span class="stok-val">${fmtNumber(item.stok)}</span> <span class="satuan-muted">${escapeHtml(item.satuan)}</span></td>
                        <td class="num"><span class="harga-val">${fmtRupiah(item.harga)}</span></td>
                        <td>${highlightText(item.lokasi_gudang, meta.search)}</td>
                        <td class="date-muted">${escapeHtml(item.created_at.slice(0, 16))}</td>
                    </tr>
                `;
            })
            .join('');
    }

    function renderPagination(meta) {
        $('#pagingInfo').textContent =
            meta.total_filtered > 0
                ? `Menampilkan ${fmtNumber(meta.from)}–${fmtNumber(meta.to)} dari ${fmtNumber(meta.total_filtered)} data (Hal. ${fmtNumber(meta.page)} / ${fmtNumber(meta.total_pages)})`
                : 'Menampilkan 0 data';

        const jumpInput = $('#jumpPageInput');
        jumpInput.max = String(meta.total_pages);
        jumpInput.value = String(meta.page);

        const nav = $('#pagingControls');
        const cur = meta.page;
        const total = meta.total_pages;

        const buttons = [];
        buttons.push(`<button type="button" class="page-btn" data-page="1" ${cur <= 1 ? 'disabled' : ''} title="Halaman Pertama">&laquo;</button>`);
        buttons.push(`<button type="button" class="page-btn" data-page="${cur - 1}" ${cur <= 1 ? 'disabled' : ''} title="Sebelumnya">&lsaquo;</button>`);

        const pages = [];
        const addPage = (p) => {
            if (p >= 1 && p <= total && !pages.includes(p)) pages.push(p);
        };

        addPage(1);
        for (let p = cur - 2; p <= cur + 2; p++) addPage(p);
        addPage(total);
        pages.sort((a, b) => a - b);

        let prev = 0;
        pages.forEach((p) => {
            if (prev && p - prev > 1) {
                buttons.push('<span class="page-ellipsis">&hellip;</span>');
            }
            buttons.push(
                `<button type="button" class="page-btn ${p === cur ? 'active' : ''}" data-page="${p}" ${p === cur ? 'aria-current="page"' : ''}>${p}</button>`
            );
            prev = p;
        });

        buttons.push(`<button type="button" class="page-btn" data-page="${cur + 1}" ${cur >= total ? 'disabled' : ''} title="Berikutnya">&rsaquo;</button>`);
        buttons.push(`<button type="button" class="page-btn" data-page="${total}" ${cur >= total ? 'disabled' : ''} title="Halaman Terakhir">&raquo;</button>`);

        nav.innerHTML = buttons.join('');
    }

    function syncCategoryActiveUI() {
        $$('.filter-pills .pill').forEach((btn) => {
            btn.classList.toggle('active', btn.dataset.kategori === state.kategori);
        });
        $$('.kpi-clickable').forEach((card) => {
            card.classList.toggle('active-card', card.dataset.filter === state.kategori && state.kategori !== '');
        });
    }

    function clearFormErrors() {
        $$('.field-error').forEach((el) => (el.textContent = ''));
        const fb = $('#formFeedback');
        fb.classList.add('hidden');
        fb.textContent = '';
    }

    function bindEvents() {
        // Pencarian dengan debounce 250ms
        const searchInput = $('#searchInput');
        const clearBtn = $('#btnClearSearch');

        searchInput.addEventListener('input', () => {
            const val = searchInput.value.trim();
            clearBtn.classList.toggle('hidden', val === '');
            clearTimeout(searchTimer);
            searchTimer = setTimeout(() => {
                state.search = val;
                state.page = 1;
                loadBarang();
            }, 250);
        });

        clearBtn.addEventListener('click', () => {
            searchInput.value = '';
            clearBtn.classList.add('hidden');
            state.search = '';
            state.page = 1;
            loadBarang();
            searchInput.focus();
        });

        // Filter kategori pills
        $$('.filter-pills .pill').forEach((btn) => {
            btn.addEventListener('click', () => {
                state.kategori = btn.dataset.kategori || '';
                state.page = 1;
                syncCategoryActiveUI();
                loadBarang();
            });
        });

        // Klik KPI card kategori untuk filter cepat
        $$('.kpi-clickable, .kpi-total').forEach((card) => {
            card.addEventListener('click', () => {
                const target = card.dataset.filter || '';
                state.kategori = state.kategori === target ? '' : target;
                state.page = 1;
                syncCategoryActiveUI();
                loadBarang();
                $('#data-barang-section').scrollIntoView({ behavior: 'smooth', block: 'start' });
            });
        });

        // Sort select
        $('#sortSelect').addEventListener('change', (e) => {
            const [sort, order] = e.target.value.split(':');
            state.sort = sort;
            state.order = order;
            state.page = 1;
            loadBarang();
        });

        // Pagination button click
        $('#pagingControls').addEventListener('click', (e) => {
            const btn = e.target.closest('.page-btn');
            if (!btn || btn.disabled) return;
            const targetPage = parseInt(btn.dataset.page, 10);
            if (!isNaN(targetPage) && targetPage !== state.page) {
                state.page = targetPage;
                loadBarang();
            }
        });

        // Jump to page form
        $('#jumpPageForm').addEventListener('submit', (e) => {
            e.preventDefault();
            const val = parseInt($('#jumpPageInput').value, 10);
            if (!isNaN(val)) {
                state.page = Math.max(1, Math.min(state.totalPages, val));
                loadBarang();
            }
        });

        // Segmented toggle chart metric
        $$('.seg-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                $$('.seg-btn').forEach((b) => b.classList.remove('active'));
                btn.classList.add('active');
                state.chartMetric = btn.dataset.chartMetric;
                if (state.lastSummary) renderCharts(state.lastSummary);
            });
        });

        // Auto-sarankan lokasi gudang & satuan saat pilih kategori di form
        $('#inputKategori').addEventListener('change', (e) => {
            const kat = e.target.value;
            const lokasiInput = $('#inputLokasi');
            const satuanSelect = $('#inputSatuan');
            if (!lokasiInput.value.trim()) {
                if (kat === 'Elektronik') lokasiInput.placeholder = 'Contoh: Gudang A - Rak 02B';
                if (kat === 'Pecah Belah') lokasiInput.placeholder = 'Contoh: Gudang B - Rak 05A';
                if (kat === 'ATK') lokasiInput.placeholder = 'Contoh: Gudang C - Rak 08C';
            }
            if (kat === 'Elektronik') satuanSelect.value = 'Unit';
            if (kat === 'Pecah Belah') satuanSelect.value = 'Set';
            if (kat === 'ATK') satuanSelect.value = 'Box';
        });

        // Tombol Tambah Barang fokus ke input nama
        $('#btnGoTambah').addEventListener('click', () => {
            setTimeout(() => $('#inputNama')?.focus(), 450);
        });

        // Submit Form Tambah Barang via REST API POST
        $('#formTambahBarang').addEventListener('submit', async (e) => {
            e.preventDefault();
            clearFormErrors();

            const submitBtn = $('#btnSubmitBarang');
            const formData = new FormData(e.target);
            const payload = {
                nama_barang: (formData.get('nama_barang') || '').toString().trim(),
                kategori: (formData.get('kategori') || '').toString().trim(),
                kode_barang: (formData.get('kode_barang') || '').toString().trim(),
                stok: formData.get('stok'),
                satuan: (formData.get('satuan') || 'Unit').toString().trim(),
                harga: formData.get('harga'),
                lokasi_gudang: (formData.get('lokasi_gudang') || '').toString().trim(),
                keterangan: (formData.get('keterangan') || '').toString().trim(),
            };

            submitBtn.disabled = true;
            submitBtn.textContent = 'Menyimpan...';

            try {
                const res = await fetch('api/barang.php', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        Accept: 'application/json',
                    },
                    body: JSON.stringify(payload),
                });
                const json = await res.json();

                if (!res.ok || json.status !== 'success') {
                    if (json.errors) {
                        Object.entries(json.errors).forEach(([field, msg]) => {
                            const errEl = document.querySelector(`[data-error-for="${field}"]`);
                            if (errEl) errEl.textContent = msg;
                        });
                    }
                    const fb = $('#formFeedback');
                    fb.textContent = json.message || 'Gagal menyimpan data barang.';
                    fb.className = 'form-feedback error';
                    showToast(json.message || 'Periksa kembali isian form.', 'error');
                    return;
                }

                // Berhasil!
                e.target.reset();
                const fb = $('#formFeedback');
                fb.innerHTML = `<strong>Berhasil!</strong> ${escapeHtml(json.message)} Total data barang PT ABC kini <strong>${fmtNumber(json.summary.total_barang)}</strong>.`;
                fb.className = 'form-feedback success';
                showToast(json.message, 'success');

                // Kembali ke halaman 1 urutan terbaru agar barang baru langsung terlihat di baris pertama
                state.page = 1;
                state.search = '';
                state.kategori = '';
                state.sort = 'id';
                state.order = 'desc';
                $('#searchInput').value = '';
                $('#btnClearSearch').classList.add('hidden');
                $('#sortSelect').value = 'id:desc';
                syncCategoryActiveUI();
                await loadBarang();
            } catch (err) {
                const fb = $('#formFeedback');
                fb.textContent = 'Terjadi kesalahan jaringan: ' + err.message;
                fb.className = 'form-feedback error';
                showToast('Gagal menghubungi API.', 'error');
            } finally {
                submitBtn.disabled = false;
                submitBtn.innerHTML =
                    '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2z"></path><polyline points="17 21 17 13 7 13 7 21"></polyline><polyline points="7 3 7 8 15 8"></polyline></svg> Simpan Data Barang';
            }
        });

        $('#btnResetForm').addEventListener('click', () => {
            clearFormErrors();
        });

        // Preview API JSON inline
        $$('.btn-preview-api').forEach((btn) => {
            btn.addEventListener('click', async () => {
                const path = btn.dataset.path;
                const box = $('#jsonPreviewBox');
                const content = $('#jsonPreviewContent');
                const title = $('#jsonPreviewTitle');

                box.classList.remove('hidden');
                title.textContent = `GET ${new URL(path, window.location.href).href}`;
                content.textContent = 'Mengambil respon JSON...';

                try {
                    const res = await fetch(path, { headers: { Accept: 'application/json' } });
                    const text = await res.text();
                    content.textContent = text;
                } catch (err) {
                    content.textContent = 'Gagal memuat API: ' + err.message;
                }
            });
        });

        $('#btnClosePreview').addEventListener('click', () => {
            $('#jsonPreviewBox').classList.add('hidden');
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        bindEvents();
        loadBarang();
    });
})();
