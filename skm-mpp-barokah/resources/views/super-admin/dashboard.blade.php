{{-- resources/views/super-admin/dashboard.blade.php --}}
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
                    <div class="sa-hero-kicker">SKM PORTAL • SUPER ADMIN</div>
                    <h2 class="sa-hero-title mb-1">Ringkasan Kinerja Survei</h2>
                    <div class="sa-hero-sub">
                        Monitoring cepat performa layanan berdasarkan Survei Kepuasan Masyarakat sesuai periode yang dipilih.
                    </div>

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

            {{-- PENGATURAN PUBLIK --}}
            <div class="mt-3 p-3 rounded-4" style="background: rgba(255,255,255,.10); border: 1px solid rgba(255,255,255,.18);">
                <div class="d-flex justify-content-between align-items-center gap-3 flex-wrap">
                    <div>
                        <div class="fw-semibold text-white">Publikasikan Filter ke Dashboard Masyarakat</div>
                        <div class="small text-white-50">
                            Pilih apakah periode saat ini hanya untuk Super Admin atau juga ditampilkan di dashboard masyarakat.
                        </div>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <div class="form-check form-switch text-white m-0">
                            <input class="form-check-input" type="checkbox" id="saSyncPublic">
                            <label class="form-check-label ms-1" for="saSyncPublic">
                                Sinkronkan ke Dashboard Masyarakat
                            </label>
                        </div>

                        <button id="saSavePublicSettingBtn" type="button"
                                class="btn btn-sm btn-light rounded-pill px-3">
                            Simpan Pengaturan
                        </button>
                    </div>
                </div>

                <div class="small text-white-50 mt-2">
                    Status publik:
                    <span id="saPublicStatus" class="text-white fw-semibold">Belum dipublikasikan</span>
                    <span class="mx-1">•</span>
                    Periode publik:
                    <span id="saPublicPeriode" class="text-white fw-semibold">-</span>
                    <span class="mx-1">•</span>
                    Terakhir dipublikasikan:
                    <span id="saPublicPublishedAt" class="text-white fw-semibold">-</span>
                </div>
            </div>

            <div class="row align-items-center mt-3 g-3">
                <div class="col-lg-5">
                    {{-- SCORE RING --}}
                    <div class="sa-score-wrap">
                        <div class="sa-score-ring" style="--p: {{ $p }};"></div>

                        <div class="sa-score-center">
                            <div class="score"><span id="saSkorIKM">—</span></div>
                            <div class="label">Skor IKM</div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 flex-wrap mt-2">
                        <a href="#" class="btn sa-btn-brand">Lihat Laporan Lengkap</a>
                        <a href="#detail-instansi" class="btn btn-outline-light rounded-pill px-4">Detail Instansi</a>
                    </div>

                    <div class="small mt-2 text-white-50">
                        Update terakhir: <span id="saUpdatedAt" class="text-white fw-semibold">—</span>
                    </div>
                </div>

                <div class="col-lg-7">
                    <div class="sa-glass-row">
                        <div class="sa-glass">
                            <div class="t">Total Survei Dikirim</div>
                            <div class="v"><span id="saTotalSurvei">—</span></div>
                        </div>
                        <div class="sa-glass">
                            <div class="t">Total Responden</div>
                            <div class="v"><span id="saTotalResponden">—</span></div>
                        </div>
                        <div class="sa-glass">
                            <div class="t">Periode Aktif</div>
                            <div class="v text-capitalize"><span id="saPeriodeAktif">{{ $periode }}</span></div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    {{-- CARD GRAFIK --}}
    <div class="row mt-4">
        <div class="col-12">
            <div class="sa-card-clean">
                <div class="p-4">

                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <div class="text-muted small text-uppercase" style="letter-spacing:.08em;">
                                Nilai IKM Antar Instansi
                            </div>
                            <div class="fw-bold">Grafik Ringkas</div>
                        </div>
                        <a href="#" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                            Lihat detail
                        </a>
                    </div>

                    <div class="rounded-4"
                         style="min-height:200px; background:#f7f9fc; border:1px dashed #d8deea; padding:12px;">
                        <canvas id="saChartInstansi" style="width:100%; height:190px;"></canvas>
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
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <div class="text-muted small text-uppercase" style="letter-spacing:.08em;">
                                Detail Kinerja Tiap Instansi
                            </div>
                            <div class="fw-bold">Daftar Instansi</div>
                        </div>

                        <div class="d-flex gap-2 align-items-center">
                            <select id="saExportFormat" class="form-select form-select-sm" style="width: 120px;">
                                <option value="pdf">PDF</option>
                                <option value="xlsx">XLSX</option>
                                <option value="csv">CSV</option>
                            </select>

                            <button id="saExportBtn" type="button"
                                    class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                Export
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

    let chartInstance = null;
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
            const ring = document.querySelector('.sa-score-ring');
            const tbody = document.getElementById('saTableInstansiBody');
            const ctx = document.getElementById('saChartInstansi');

            if (totalSurveiEl) totalSurveiEl.textContent = cards.total_survei ?? 0;
            if (totalRespondenEl) totalRespondenEl.textContent = cards.total_responden ?? 0;
            if (periodeAktifEl) periodeAktifEl.textContent = d.periode ?? periode;
            if (skorIkmEl) skorIkmEl.textContent = Number(cards.rata_rata_nilai ?? 0).toFixed(2);
            if (updatedAtEl) updatedAtEl.textContent = new Date().toLocaleString('id-ID');

            if (ring) {
                const persen = Math.min(Number(cards.rata_rata_nilai ?? 0), 100);
                ring.style.setProperty('--p', persen);
            }

            const labels = (d.grafik || []).map(item => item.label);
            const values = (d.grafik || []).map(item => item.total);

            if (ctx && typeof Chart !== 'undefined') {
                if (chartInstance) {
                    chartInstance.destroy();
                }

                chartInstance = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Jumlah Survei',
                            data: values,
                            tension: 0.35,
                            fill: false
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true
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
                        tbody.innerHTML += `
                            <tr>
                                <td>${i + 1}</td>
                                <td>${row.nama_instansi ?? '-'}</td>
                                <td>${Number(row.rata_nilai ?? 0).toFixed(2)}</td>
                                <td>${row.total_survei ?? 0}</td>
                                <td><span class="badge bg-success">Aktif</span></td>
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