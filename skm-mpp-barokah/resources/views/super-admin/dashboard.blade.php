@extends('layouts.super-admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
@php
    $periode = request('periode', 'bulanan');
    $p = 0;

    $heroPath = public_path('images/hero-skm.jpg');
    $hasHeroImg = file_exists($heroPath);
    $heroBg = asset('images/hero-skm.jpg');
@endphp

<div class="sa-dashboard-v2 sa-dashboard-v2-compact">
    <div id="saDashboardMarker" class="d-none"></div>

    <div class="sa-dashboard-wrap">

        {{-- HERO --}}
        <div
            @class(['ikm-hero', 'sa-hero', 'no-img' => !$hasHeroImg])
            @style([
                "background-image: url($heroBg)" => $hasHeroImg,
            ])
        >
            <div class="ikm-hero-overlay"></div>

            <div class="ikm-hero-content">
                <div class="d-flex align-items-start justify-content-between gap-3 flex-wrap">
                    <div>
                        <div class="sa-hero-kicker">
                            <i class="bi bi-speedometer2 me-2"></i>
                            Dashboard Super Admin
                        </div>

                        <h2 class="sa-hero-title mb-2">Ringkasan Kinerja Survei</h2>

                        <div id="saDashboardError" class="small text-warning mt-2"></div>
                        <div id="saPublicSettingMessage" class="small text-info mt-2"></div>
                    </div>

                    {{-- FILTER PERIODE --}}
                    <div class="sa-filter-chip d-flex align-items-center gap-2">
                        <span class="small text-white-50 d-none d-sm-inline">Periode</span>

                        <select id="saPeriodeSelect" name="periode" class="form-select form-select-sm">
                            <option value="harian" {{ $periode === 'harian' ? 'selected' : '' }}>Harian</option>
                            <option value="bulanan" {{ $periode === 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                            <option value="triwulan" {{ $periode === 'triwulan' ? 'selected' : '' }}>Triwulan</option>
                        </select>
                    </div>
                </div>

                <div class="row align-items-center mt-4 g-4">
                    <div class="col-lg-5">
                        {{-- SCORE RING --}}
                        <div class="sa-score-wrap">
                            <div class="sa-score-ring" style="--p: {{ $p }};"></div>

                            <div class="sa-score-center">
                                <div class="score"><span id="saSkorIKM">—</span></div>
                                <div class="label">Skor IKM</div>
                            </div>
                        </div>

                        <div class="d-flex gap-2 flex-wrap mt-3">
                            <a href="#" class="btn sa-btn-brand">Lihat Laporan Lengkap</a>
                            <a href="#detail-instansi" class="btn btn-outline-light rounded-pill px-4">Detail Instansi</a>
                        </div>

                        <div class="small mt-3 text-white-50">
                            Update terakhir: <span id="saUpdatedAt" class="text-white fw-semibold">—</span>
                        </div>
                    </div>

                    <div class="col-lg-7">
                        <div class="sa-kpi-split">
                            <div class="sa-kpi-col">
                                <div class="sa-glass sa-glass-sm">
                                    <div class="t">Total Survei Dikirim</div>
                                    <div class="v"><span id="saTotalSurvei">—</span></div>
                                </div>

                                <div class="sa-glass sa-glass-sm">
                                    <div class="t">Total Responden</div>
                                    <div class="v"><span id="saTotalResponden">—</span></div>
                                </div>
                            </div>

                            <div class="sa-kpi-col sa-kpi-col-main">
                                <div class="sa-glass sa-glass-lg">
                                    <div class="t">Periode Aktif</div>
                                    <div class="v text-capitalize"><span id="saPeriodeAktif">{{ $periode }}</span></div>
                                    <div class="sa-mini-note">
                                        Periode data yang sedang ditampilkan pada dashboard
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- PENGATURAN PUBLIKASI --}}
        <div class="row mt-4">
            <div class="col-12">
                <div class="sa-public-card sa-public-card-polished">
                    <div class="sa-public-top">
                        <div class="sa-public-left">
                            <div class="sa-section-kicker">Pengaturan Dashboard Publik</div>
                            <div class="sa-section-title mb-1">Publikasikan Filter ke Dashboard Masyarakat</div>
                        </div>

                        <div class="sa-public-right">
                            <div class="sa-public-action-stack">
                                <label class="sa-switch-card" for="saSyncPublic">
                                    <div class="form-check form-switch m-0">
                                        <input class="form-check-input" type="checkbox" id="saSyncPublic">
                                    </div>
                                    <div class="sa-switch-text">
                                        <div class="sa-switch-title">Sinkronkan ke Dashboard Masyarakat</div>
                                        <div class="sa-switch-sub">Aktifkan agar filter periode tampil di dashboard publik</div>
                                    </div>
                                </label>

                                <button id="saSavePublicSettingBtn" type="button" class="btn sa-btn-report sa-btn-public-save">
                                    <i class="bi bi-megaphone me-2"></i>
                                    Simpan Pengaturan
                                </button>
                            </div>
                        </div>
                    </div>

                    <div class="sa-public-divider"></div>

                    <div class="sa-public-meta-grid">
                        <div class="sa-public-meta-item">
                            <div class="sa-public-meta-label">Status Publik</div>
                            <div class="sa-public-meta-value" id="saPublicStatus">Belum dipublikasikan</div>
                        </div>

                        <div class="sa-public-meta-item">
                            <div class="sa-public-meta-label">Periode Publik</div>
                            <div class="sa-public-meta-value text-capitalize" id="saPublicPeriode">-</div>
                        </div>

                        <div class="sa-public-meta-item sa-public-meta-item-wide">
                            <div class="sa-public-meta-label">Terakhir Dipublikasikan</div>
                            <div class="sa-public-meta-value" id="saPublicPublishedAt">-</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- CARD GRAFIK --}}
        <div class="row mt-4 g-4 sa-chart-row-compact">
            <div class="col-12 col-xl-4">
                <div class="sa-card-clean h-100">
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
                            <div>
                                <div class="sa-section-kicker">Peringkat Kinerja Instansi</div>
                                <div class="sa-section-title">Nilai IKM Antar Instansi</div>
                                <div class="sa-chart-note">Menampilkan 10 instansi teratas</div>
                            </div>
                        </div>

                        <div class="sa-chart-box sa-chart-box-compact" id="saChartBoxIkmInstansi">
                            <canvas id="saChartIkmInstansi"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-4">
                <div class="sa-card-clean h-100">
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
                            <div>
                                <div class="sa-section-kicker">Tren Kinerja</div>
                                <div class="sa-section-title">Tren Nilai IKM per Periode</div>
                                <div class="sa-chart-note">Sesuai periode aktif yang dipilih</div>
                            </div>
                        </div>

                        <div class="sa-chart-box sa-chart-box-compact" id="saChartBoxTrendIkm">
                            <canvas id="saChartTrendIkm"></canvas>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-xl-4">
                <div class="sa-card-clean h-100">
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-start mb-3 flex-wrap gap-2">
                            <div>
                                <div class="sa-section-kicker">Volume Partisipasi</div>
                                <div class="sa-section-title">Jumlah Responden per Instansi</div>
                                <div class="sa-chart-note">Menampilkan 10 instansi teratas</div>
                            </div>
                        </div>

                        <div class="sa-chart-box sa-chart-box-compact" id="saChartBoxRespondenInstansi">
                            <canvas id="saChartRespondenInstansi"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TABEL DETAIL --}}
        <div class="row mt-4" id="detail-instansi">
            <div class="col-12">
                <div class="sa-card-clean">
                    <div class="p-4">
                        <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-2">
                            <div>
                                <div class="sa-section-kicker">Detail Kinerja Tiap Instansi</div>
                                <div class="sa-section-title">Daftar Instansi</div>
                            </div>

                            <div class="d-flex gap-2 align-items-center">
                                <select id="saExportFormat" class="form-select form-select-sm sa-export-select">
                                    <option value="pdf">PDF</option>
                                    <option value="xlsx">XLSX</option>
                                    <option value="csv">CSV</option>
                                </select>

                                <button id="saExportBtn" type="button" class="btn sa-btn-report">
                                    <i class="bi bi-file-earmark-text me-2"></i>
                                    Buat Laporan
                                </button>
                            </div>
                        </div>

                        <div class="table-responsive">
                            <table class="table sa-table align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th style="width: 56px;">No</th>
                                        <th>Nama Instansi</th>
                                        <th style="width: 130px;">Nilai IKM</th>
                                        <th style="width: 130px;">Total Survei</th>
                                        <th style="width: 130px;">Status</th>
                                        <th style="width: 140px;">Responden</th>
                                    </tr>
                                </thead>

                                <tbody id="saTableInstansiBody">
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            Memuat data...
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const marker = document.getElementById('saDashboardMarker');
    if (!marker) return;

    const periodeSelect = document.getElementById('saPeriodeSelect');
    const errorBox = document.getElementById('saDashboardError');
    const exportBtn = document.getElementById('saExportBtn');
    const exportFormat = document.getElementById('saExportFormat');

    const syncPublicEl = document.getElementById('saSyncPublic');
    const savePublicBtn = document.getElementById('saSavePublicSettingBtn');
    const publicStatusEl = document.getElementById('saPublicStatus');
    const publicPeriodeEl = document.getElementById('saPublicPeriode');
    const publicPublishedAtEl = document.getElementById('saPublicPublishedAt');
    const publicMsgEl = document.getElementById('saPublicSettingMessage');

    let ikmInstansiChart = null;
    let trendIkmChart = null;
    let respondenInstansiChart = null;
    let activeController = null;
    let latestRequestId = 0;

    function formatDateTime(value) {
        if (!value) return '-';

        const d = new Date(value);
        if (Number.isNaN(d.getTime())) return value;

        return d.toLocaleString('id-ID', {
            dateStyle: 'long',
            timeStyle: 'short'
        }) + ' WITA';
    }

    function renderEmptyState(containerId, message) {
        const box = document.getElementById(containerId);
        if (!box) return;

        box.innerHTML = `
            <div class="d-flex align-items-center justify-content-center h-100 text-muted fw-semibold text-center px-3">
                ${message}
            </div>
        `;
    }

    function resetCanvas(containerId, canvasId) {
        const box = document.getElementById(containerId);
        if (!box) return null;

        box.innerHTML = `<canvas id="${canvasId}"></canvas>`;
        return document.getElementById(canvasId);
    }

    async function loadPublicSetting() {
        try {
            const res = await fetch('/api/super-admin/dashboard/public-setting', {
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!res.ok) {
                throw new Error(`HTTP ${res.status}`);
            }

            const json = await res.json();
            const d = json.data || {};

            if (syncPublicEl) {
                syncPublicEl.checked = !!d.is_public_sync;
            }

            if (publicStatusEl) {
                publicStatusEl.textContent = d.is_public_sync ? 'Tersinkron ke masyarakat' : 'Hanya untuk Super Admin';
            }

            if (publicPeriodeEl) {
                publicPeriodeEl.textContent = d.public_periode ?? '-';
            }

            if (publicPublishedAtEl) {
                publicPublishedAtEl.textContent = formatDateTime(d.published_at);
            }
        } catch (error) {
            console.error('[PUBLIC SETTING LOAD ERROR]', error);
            if (publicMsgEl) {
                publicMsgEl.textContent = 'Gagal memuat pengaturan publik.';
            }
        }
    }

    async function savePublicSetting() {
        try {
            if (publicMsgEl) {
                publicMsgEl.textContent = 'Menyimpan pengaturan...';
            }

            const payload = {
                public_periode: periodeSelect?.value || 'bulanan',
                is_public_sync: !!syncPublicEl?.checked
            };

            const res = await fetch('/api/super-admin/dashboard/public-setting', {
                method: 'POST',
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || ''
                },
                body: JSON.stringify(payload)
            });

            if (!res.ok) {
                throw new Error(`HTTP ${res.status}`);
            }

            const json = await res.json();
            const d = json.data || {};

            if (publicStatusEl) {
                publicStatusEl.textContent = d.is_public_sync ? 'Tersinkron ke masyarakat' : 'Hanya untuk Super Admin';
            }

            if (publicPeriodeEl) {
                publicPeriodeEl.textContent = d.public_periode ?? '-';
            }

            if (publicPublishedAtEl) {
                publicPublishedAtEl.textContent = formatDateTime(d.published_at);
            }

            if (publicMsgEl) {
                publicMsgEl.textContent = json.message || 'Pengaturan berhasil disimpan.';
            }
        } catch (error) {
            console.error('[PUBLIC SETTING SAVE ERROR]', error);
            if (publicMsgEl) {
                publicMsgEl.textContent = 'Gagal menyimpan pengaturan publik.';
            }
        }
    }

    async function loadDashboard() {
        if (!periodeSelect) return;

        const requestId = ++latestRequestId;
        const periode = periodeSelect.value;

        try {
            if (activeController) {
                activeController.abort();
            }

            activeController = new AbortController();

            const url = `/api/super-admin/dashboard?periode=${encodeURIComponent(periode)}`;

            const res = await fetch(url, {
                credentials: 'same-origin',
                headers: {
                    'Accept': 'application/json'
                },
                signal: activeController.signal
            });

            if (!res.ok) {
                throw new Error(`HTTP ${res.status}`);
            }

            const json = await res.json();

            if (requestId !== latestRequestId) {
                return;
            }

            const d = json.data || {};
            const cards = d.cards || {};

            const totalSurveiEl = document.getElementById('saTotalSurvei');
            const totalRespondenEl = document.getElementById('saTotalResponden');
            const periodeAktifEl = document.getElementById('saPeriodeAktif');
            const skorIkmEl = document.getElementById('saSkorIKM');
            const updatedAtEl = document.getElementById('saUpdatedAt');
            const ring = document.querySelector('.sa-dashboard-v2 .sa-score-ring');
            const tbody = document.getElementById('saTableInstansiBody');

            if (totalSurveiEl) totalSurveiEl.textContent = cards.total_survei ?? 0;
            if (totalRespondenEl) totalRespondenEl.textContent = cards.total_responden ?? 0;
            if (periodeAktifEl) periodeAktifEl.textContent = d.periode ?? periode;
            if (skorIkmEl) skorIkmEl.textContent = Number(cards.rata_rata_nilai ?? 0).toFixed(2);
            if (updatedAtEl) updatedAtEl.textContent = new Date().toLocaleString('id-ID');

            if (ring) {
                const persen = Math.min(Number(cards.rata_rata_nilai ?? 0), 100);
                ring.style.setProperty('--p', persen);
            }

            if (ikmInstansiChart) {
                ikmInstansiChart.destroy();
                ikmInstansiChart = null;
            }
            if (trendIkmChart) {
                trendIkmChart.destroy();
                trendIkmChart = null;
            }
            if (respondenInstansiChart) {
                respondenInstansiChart.destroy();
                respondenInstansiChart = null;
            }

            const ikmInstansiTop10 = (d.ikm_antar_instansi || []).slice(0, 10);
            const ikmInstansiLabels = ikmInstansiTop10.map(item => item.nama_instansi ?? '-');
            const ikmInstansiValues = ikmInstansiTop10.map(item => Number(item.rata_nilai ?? 0));

            const trendIkmLabels = (d.tren_ikm || []).map(item => item.label ?? '-');
            const trendIkmValues = (d.tren_ikm || []).map(item => Number(item.nilai_ikm ?? 0));

            const respondenTop10 = (d.responden_per_instansi || []).slice(0, 10);
            const respondenLabels = respondenTop10.map(item => item.nama_instansi ?? '-');
            const respondenValues = respondenTop10.map(item => Number(item.total_responden ?? 0));

            const ikmInstansiCanvas = resetCanvas('saChartBoxIkmInstansi', 'saChartIkmInstansi');
            const trendIkmCanvas = resetCanvas('saChartBoxTrendIkm', 'saChartTrendIkm');
            const respondenInstansiCanvas = resetCanvas('saChartBoxRespondenInstansi', 'saChartRespondenInstansi');

            if (!ikmInstansiLabels.length || !ikmInstansiValues.length) {
                renderEmptyState('saChartBoxIkmInstansi', 'Belum ada data nilai IKM antar instansi');
            } else if (ikmInstansiCanvas && typeof Chart !== 'undefined') {
                ikmInstansiChart = new Chart(ikmInstansiCanvas, {
                    type: 'bar',
                    data: {
                        labels: ikmInstansiLabels,
                        datasets: [{
                            label: 'Nilai IKM',
                            data: ikmInstansiValues,
                            backgroundColor: 'rgba(37, 99, 235, 0.85)',
                            borderColor: '#2563eb',
                            borderWidth: 1,
                            borderRadius: 8,
                            borderSkipped: false,
                            barThickness: 18
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        indexAxis: 'y',
                        plugins: {
                            legend: {
                                display: true,
                                labels: {
                                    boxWidth: 12,
                                    color: '#334155',
                                    font: {
                                        size: 11,
                                        weight: '600'
                                    }
                                }
                            },
                            tooltip: {
                                backgroundColor: '#0f172a',
                                titleColor: '#ffffff',
                                bodyColor: '#e2e8f0',
                                padding: 10,
                                cornerRadius: 10,
                                displayColors: true,
                                callbacks: {
                                    label: function(context) {
                                        return ` Nilai IKM: ${Number(context.raw).toFixed(2)}`;
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                max: 100,
                                ticks: {
                                    color: '#64748b',
                                    font: {
                                        size: 10
                                    }
                                },
                                grid: {
                                    color: 'rgba(148,163,184,0.12)',
                                    drawBorder: false
                                }
                            },
                            y: {
                                ticks: {
                                    color: '#334155',
                                    autoSkip: false,
                                    font: {
                                        size: 10
                                    }
                                },
                                grid: {
                                    display: false,
                                    drawBorder: false
                                }
                            }
                        }
                    }
                });
            }

            if (!trendIkmLabels.length || !trendIkmValues.length) {
                renderEmptyState('saChartBoxTrendIkm', 'Belum ada data tren IKM untuk periode ini');
            } else if (trendIkmCanvas && typeof Chart !== 'undefined') {
                trendIkmChart = new Chart(trendIkmCanvas, {
                    type: 'line',
                    data: {
                        labels: trendIkmLabels,
                        datasets: [{
                            label: 'Tren Nilai IKM',
                            data: trendIkmValues,
                            tension: 0.35,
                            fill: true,
                            borderWidth: 2.5,
                            borderColor: '#06b6d4',
                            backgroundColor: 'rgba(6, 182, 212, 0.12)',
                            pointBackgroundColor: '#06b6d4',
                            pointBorderColor: '#ffffff',
                            pointBorderWidth: 2,
                            pointRadius: 4,
                            pointHoverRadius: 6
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: true,
                                labels: {
                                    boxWidth: 12,
                                    color: '#334155',
                                    font: {
                                        size: 11,
                                        weight: '600'
                                    }
                                }
                            },
                            tooltip: {
                                backgroundColor: '#0f172a',
                                titleColor: '#ffffff',
                                bodyColor: '#e2e8f0',
                                padding: 10,
                                cornerRadius: 10,
                                displayColors: true,
                                callbacks: {
                                    label: function(context) {
                                        return ` Nilai IKM: ${Number(context.raw).toFixed(2)}`;
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                ticks: {
                                    color: '#64748b',
                                    font: {
                                        size: 10
                                    }
                                },
                                grid: {
                                    color: 'rgba(148,163,184,0.10)',
                                    drawBorder: false
                                }
                            },
                            y: {
                                beginAtZero: true,
                                max: 100,
                                ticks: {
                                    color: '#64748b',
                                    font: {
                                        size: 10
                                    }
                                },
                                grid: {
                                    color: 'rgba(148,163,184,0.12)',
                                    drawBorder: false
                                }
                            }
                        }
                    }
                });
            }

            if (!respondenLabels.length || !respondenValues.length) {
                renderEmptyState('saChartBoxRespondenInstansi', 'Belum ada data responden per instansi');
            } else if (respondenInstansiCanvas && typeof Chart !== 'undefined') {
                respondenInstansiChart = new Chart(respondenInstansiCanvas, {
                    type: 'bar',
                    data: {
                        labels: respondenLabels,
                        datasets: [{
                            label: 'Jumlah Responden',
                            data: respondenValues,
                            backgroundColor: 'rgba(16, 185, 129, 0.85)',
                            borderColor: '#10b981',
                            borderWidth: 1,
                            borderRadius: 8,
                            borderSkipped: false,
                            barThickness: 18
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        indexAxis: 'y',
                        plugins: {
                            legend: {
                                display: true,
                                labels: {
                                    boxWidth: 12,
                                    color: '#334155',
                                    font: {
                                        size: 11,
                                        weight: '600'
                                    }
                                }
                            },
                            tooltip: {
                                backgroundColor: '#0f172a',
                                titleColor: '#ffffff',
                                bodyColor: '#e2e8f0',
                                padding: 10,
                                cornerRadius: 10,
                                displayColors: true,
                                callbacks: {
                                    label: function(context) {
                                        return ` Jumlah Responden: ${context.raw}`;
                                    }
                                }
                            }
                        },
                        scales: {
                            x: {
                                beginAtZero: true,
                                ticks: {
                                    color: '#64748b',
                                    precision: 0,
                                    font: {
                                        size: 10
                                    }
                                },
                                grid: {
                                    color: 'rgba(148,163,184,0.12)',
                                    drawBorder: false
                                }
                            },
                            y: {
                                ticks: {
                                    color: '#334155',
                                    autoSkip: false,
                                    font: {
                                        size: 10
                                    }
                                },
                                grid: {
                                    display: false,
                                    drawBorder: false
                                }
                            }
                        }
                    }
                });
            }

            if (tbody) {
                tbody.innerHTML = '';

                if (!d.top_instansi || d.top_instansi.length === 0) {
                    tbody.innerHTML = `
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Tidak ada data
                            </td>
                        </tr>
                    `;
                } else {
                    d.top_instansi.forEach((row, i) => {
                        const nilai = Number(row.rata_nilai ?? 0).toFixed(2);
                        const statusClass = (row.total_survei ?? 0) > 0 ? 'sa-soft-badge' : 'sa-soft-badge warn';
                        const statusText = (row.total_survei ?? 0) > 0 ? 'Aktif' : 'Belum Aktif';

                        tbody.innerHTML += `
                            <tr>
                                <td><span class="sa-rank-badge">${i + 1}</span></td>
                                <td>
                                    <div class="sa-instansi-name">${row.nama_instansi ?? '-'}</div>
                                </td>
                                <td><span class="sa-ikm-pill">${nilai}</span></td>
                                <td>${row.total_survei ?? 0}</td>
                                <td><span class="${statusClass}">${statusText}</span></td>
                                <td>${row.responden ?? 0}</td>
                            </tr>
                        `;
                    });
                }
            }

            if (errorBox) errorBox.textContent = '';
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            console.error('[DASHBOARD ERROR]', error);
            if (errorBox) errorBox.textContent = 'Gagal memuat data dashboard.';
        }
    }

    loadDashboard();
    loadPublicSetting();

    periodeSelect?.addEventListener('change', () => {
        const periode = periodeSelect.value;

        const currentUrl = new URL(window.location.href);
        currentUrl.searchParams.set('periode', periode);
        window.history.replaceState({}, '', currentUrl);

        loadDashboard();
    });

    savePublicBtn?.addEventListener('click', savePublicSetting);

    exportBtn?.addEventListener('click', () => {
        const periode = periodeSelect?.value || 'bulanan';
        const format = exportFormat?.value || 'pdf';
        const url = `/api/super-admin/laporan/export?format=${encodeURIComponent(format)}&periode=${encodeURIComponent(periode)}`;
        window.open(url, '_blank');
    });
});
</script>
@endpush