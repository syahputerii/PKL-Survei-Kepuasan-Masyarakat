{{-- resources/views/super-admin/dashboard.blade.php --}}
@extends('layouts.super-admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
@php
    $periode = request('periode', 'bulanan');

    // Semua nilai numerik akan diisi oleh API via JS
    // Jadi di server hanya siapkan placeholder aman untuk render awal
    $skorIkm = null;
    $totalSurvei = null;
    $totalResponden = null;
    $updatedAt = null;

    // Ring progress default 0 (akan diupdate JS setelah API masuk)
    $p = 0;

    $heroPath = public_path('images/hero-skm.jpg');
    $hasHeroImg = file_exists($heroPath);
@endphp

{{-- ✅ Marker agar JS tahu ini halaman Super Admin Dashboard --}}
<div id="saDashboardMarker" class="d-none"></div>

<div class="sa-dashboard-wrap">

    {{-- HERO --}}
    <div class="ikm-hero sa-hero {{ $hasHeroImg ? '' : 'no-img' }}"
         @if($hasHeroImg)
            style="background-image: url('{{ asset('images/hero-skm.jpg') }}');"
         @endif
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

                    {{-- ✅ Tempat tampilkan error API (opsional) --}}
                    <div id="saDashboardError" class="small text-warning mt-2"></div>
                </div>

                {{-- FILTER PERIODE (chip kanan atas) --}}
                <form method="GET"
                      action="{{ route('superadmin.dashboard') }}"
                      class="sa-filter-chip d-flex align-items-center gap-2">
                    <span class="small text-white-50 d-none d-sm-inline">Periode</span>

                    {{-- ✅ id untuk JS --}}
                    <select id="saPeriodeSelect" class="form-select form-select-sm">
                        <option value="harian"   {{ $periode === 'harian' ? 'selected' : '' }}>Harian</option>
                        <option value="bulanan"  {{ $periode === 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                        <option value="triwulan" {{ $periode === 'triwulan' ? 'selected' : '' }}>Triwulan</option>
                    </select>
                </form>
            </div>

            <div class="row align-items-center mt-3 g-3">
                <div class="col-lg-5">
                    {{-- SCORE RING --}}
                    <div class="sa-score-wrap">
                        {{-- Default p = 0, akan diganti JS --}}
                        <div class="sa-score-ring" style="--p: {{ $p }};"></div>

                        <div class="sa-score-center">
                            {{-- ✅ Diisi oleh JS --}}
                            <div class="score"><span id="saSkorIKM">—</span></div>
                            <div class="label">Skor IKM</div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 flex-wrap mt-2">
                        <a href="#" class="btn sa-btn-brand">Lihat Laporan Lengkap</a>
                        <a href="#detail-instansi" class="btn btn-outline-light rounded-pill px-4">Detail Instansi</a>
                    </div>

                    {{-- ✅ Diisi oleh JS --}}
                    <div class="small mt-2 text-white-50">
                        Update terakhir: <span id="saUpdatedAt" class="text-white fw-semibold">—</span>
                    </div>
                </div>

                <div class="col-lg-7">
                    {{-- 3 BOX OVERLAY --}}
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

                    {{-- KPI row (opsional) --}}
                    <div class="row g-3 mt-1">
                        <div class="col-md-6">
                            <div class="sa-card-clean h-100">
                                <div class="p-3 d-flex gap-3">
                                    <div class="sa-kpi-icon">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                                            <path d="M4 19V5a2 2 0 0 1 2-2h12a2 2 0 0 1 2 2v14" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                            <path d="M8 7h8M8 11h8M8 15h5" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Nilai IKM Antar Instansi</div>
                                        <div class="fw-bold">Ringkasan & tren</div>
                                        <div class="text-muted small">Siap dipasangkan dengan Chart.js.</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="sa-card-clean h-100">
                                <div class="p-3 d-flex gap-3">
                                    <div class="sa-kpi-icon">
                                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none">
                                            <path d="M3 12h18M7 12v7m5-7v7m5-7v7M6 5h12l1 4H5l1-4Z" stroke="currentColor" stroke-width="2" stroke-linecap="round"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-muted small">Insight Cepat</div>
                                        <div class="fw-bold">Top & Bottom Instansi</div>
                                        <div class="text-muted small">Tambahkan highlight performa otomatis.</div>
                                    </div>
                                </div>
                            </div>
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
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-outline-secondary rounded-pill px-3">Export</button>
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

                            {{-- ✅ tbody kosong: akan diisi API via JS --}}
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

{{-- Chart.js --}}
@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
window.addEventListener('load', () => {

    console.log('Super Admin Dashboard JS ready ✅');

    const periodeSelect = document.getElementById('saPeriodeSelect');
    const errorBox = document.getElementById('saDashboardError');

    let chartInstance = null;

    async function loadDashboard() {

        try {

            const periode = periodeSelect.value;

            console.log('FETCH →', periode);

            const res = await fetch(`/api/super-admin/dashboard?periode=${periode}`);
            const json = await res.json();

            const d = json.data;

            console.log('API DATA:', d);


            /* =========================
               CARDS
            ========================= */
            document.getElementById('saTotalSurvei').textContent =
                d.cards.total_survei ?? 0;

            document.getElementById('saTotalResponden').textContent =
                d.cards.total_responden ?? 0;

            document.getElementById('saPeriodeAktif').textContent =
                d.periode;

            document.getElementById('saSkorIKM').textContent =
                Number(d.cards.rata_rata_nilai ?? 0).toFixed(2);

            document.getElementById('saUpdatedAt').textContent =
                new Date().toLocaleString();


            /* =========================
               RING PROGRESS
               (IKM max 100)
            ========================= */
            const ring = document.querySelector('.sa-score-ring');

            const persen = Math.min(
                Number(d.cards.rata_rata_nilai ?? 0),
                100
            );

            ring.style.setProperty('--p', persen);


            /* =========================
               CHART
            ========================= */
            const labels = (d.grafik || []).map(x => x.label);
            const values = (d.grafik || []).map(x => x.total);

            const ctx = document.getElementById('saChartInstansi');

            if (chartInstance) chartInstance.destroy();

            chartInstance = new Chart(ctx, {
                type: 'line',
                data: {
                    labels,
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
                        y: { beginAtZero: true }
                    }
                }
            });


            /* =========================
               TABLE INSTANSI
            ========================= */
            const tbody = document.getElementById('saTableInstansiBody');
            tbody.innerHTML = '';

            if (!d.top_instansi || d.top_instansi.length === 0) {
                tbody.innerHTML =
                    `<tr>
                        <td colspan="6" class="text-center text-muted py-4">
                            Tidak ada data
                        </td>
                    </tr>`;
            }
            else {
                d.top_instansi.forEach((row, i) => {

                    tbody.innerHTML += `
                        <tr>
                            <td>${i + 1}</td>
                            <td>${row.nama_instansi}</td>
                            <td>${row.rata_nilai}</td>
                            <td>${row.total_survei}</td>
                            <td>Aktif</td>
                            <td>${row.responden}</td>
                        </tr>
                    `;
                });
            }


            errorBox.textContent = '';

        }
        catch (e) {

            console.error(e);

            if (errorBox) {
                errorBox.textContent = 'Gagal memuat data dashboard.';
            }
        }
    }


    /* =========================
       LOAD AWAL
    ========================= */
    loadDashboard();


    /* =========================
       FILTER PERIODE
    ========================= */
    periodeSelect.addEventListener('change', loadDashboard);

});
</script>

@endpush

@endsection