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

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', () => {
    const periodeSelect = document.getElementById('saPeriodeSelect');
    const errorBox = document.getElementById('saDashboardError');
    const exportBtn = document.getElementById('saExportBtn');
    const exportFormat = document.getElementById('saExportFormat');

    let chartInstance = null;
    let activeController = null;
    let latestRequestId = 0;

    async function loadDashboard() {
        const requestId = ++latestRequestId;
        const periode = periodeSelect.value;

        try {
            if (activeController) {
                activeController.abort();
            }

            activeController = new AbortController();

            const url = `/api/super-admin/dashboard?periode=${encodeURIComponent(periode)}`;
            console.log('[DASHBOARD REQUEST]', requestId, url);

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
            console.log('[DASHBOARD RESPONSE]', requestId, json);

            if (requestId !== latestRequestId) {
                console.log('[SKIPPED RESPONSE]', requestId, 'karena ada request lebih baru');
                return;
            }

            const d = json.data || {};

            document.getElementById('saTotalSurvei').textContent = d.cards?.total_survei ?? 0;
            document.getElementById('saTotalResponden').textContent = d.cards?.total_responden ?? 0;
            document.getElementById('saPeriodeAktif').textContent = d.periode ?? periode;
            document.getElementById('saSkorIKM').textContent = Number(d.cards?.rata_rata_nilai ?? 0).toFixed(2);
            document.getElementById('saUpdatedAt').textContent = new Date().toLocaleString('id-ID');

            const ring = document.querySelector('.sa-score-ring');
            const persen = Math.min(Number(d.cards?.rata_rata_nilai ?? 0), 100);
            ring.style.setProperty('--p', persen);

            const labels = (d.grafik || []).map(item => item.label);
            const values = (d.grafik || []).map(item => item.total);

            const ctx = document.getElementById('saChartInstansi');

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

            const tbody = document.getElementById('saTableInstansiBody');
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

            errorBox.textContent = '';

        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            console.error('[DASHBOARD ERROR]', error);
            errorBox.textContent = 'Gagal memuat data dashboard.';
        }
    }

    loadDashboard();

    periodeSelect.addEventListener('change', () => {
        const periode = periodeSelect.value;

        const currentUrl = new URL(window.location.href);
        currentUrl.searchParams.set('periode', periode);
        window.history.replaceState({}, '', currentUrl);

        loadDashboard();
    });

    exportBtn?.addEventListener('click', () => {
        const periode = periodeSelect.value;
        const format = exportFormat.value;
        const url = `/api/super-admin/laporan/export?format=${encodeURIComponent(format)}&periode=${encodeURIComponent(periode)}`;
        window.open(url, '_blank');
    });
});
</script>
@endpush

@endsection