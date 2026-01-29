{{-- resources/views/super-admin/dashboard.blade.php --}}
@extends('layouts.super-admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
@php
    $periode = request('periode', 'bulanan');

    // Placeholder (silakan ganti dari controller)
    $totalSurvei     = $totalSurvei     ?? 1234;
    $skorIkm         = $skorIkm         ?? 82.5;     // 0-100
    $totalResponden  = $totalResponden  ?? 1234;
    $updatedAt       = $updatedAt       ?? now()->translatedFormat('l, d F Y');

    $p = max(0, min(100, (float) $skorIkm));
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
                    {{-- ✅ Tambah id untuk JS --}}
                    <select id="saPeriodeSelect" name="periode" onchange="this.form.submit()" class="form-select form-select-sm">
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
                        <div class="sa-score-ring" style="--p: {{ $p }};"></div>
                        <div class="sa-score-center">
                            {{-- ✅ Tambah id untuk JS (isi skor IKM) --}}
                            <div class="score"><span id="saSkorIKM">{{ number_format($skorIkm, 1, ',', '.') }}</span></div>
                            <div class="label">Skor IKM</div>
                        </div>
                    </div>

                    <div class="d-flex gap-2 flex-wrap mt-2">
                        <a href="#" class="btn sa-btn-brand">Lihat Laporan Lengkap</a>
                        <a href="#detail-instansi" class="btn btn-outline-light rounded-pill px-4">Detail Instansi</a>
                    </div>

                    <div class="small mt-2 text-white-50">
                        Update terakhir: <span class="text-white fw-semibold">{{ $updatedAt }}</span>
                    </div>
                </div>

                <div class="col-lg-7">
                    {{-- 3 BOX OVERLAY --}}
                    <div class="sa-glass-row">
                        <div class="sa-glass">
                            <div class="t">Total Survei Dikirim</div>
                            {{-- ✅ Tambah id untuk JS --}}
                            <div class="v"><span id="saTotalSurvei">{{ number_format($totalSurvei, 0, ',', '.') }}</span></div>
                        </div>
                        <div class="sa-glass">
                            <div class="t">Total Responden</div>
                            {{-- ✅ Tambah id untuk JS --}}
                            <div class="v"><span id="saTotalResponden">{{ number_format($totalResponden, 0, ',', '.') }}</span></div>
                        </div>
                        <div class="sa-glass">
                            <div class="t">Periode Aktif</div>
                            {{-- ✅ Tambah id untuk JS --}}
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

    {{-- SECTION: CARD + CHART --}}
    <div class="row g-3 mt-3">
        <div class="col-lg-4">
            <div class="sa-card-clean">
                <div class="p-3">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <div class="text-muted small">Total IKM</div>
                            <div class="fs-3 fw-bold text-primary">{{ number_format($skorIkm, 1, ',', '.') }}</div>
                            <div class="text-muted small">Skala 0–100</div>
                        </div>
                        <span class="badge rounded-pill text-bg-primary-subtle text-primary border border-primary-subtle">
                            {{ strtoupper($periode) }}
                        </span>
                    </div>

                    <hr class="my-3">

                    <div class="small text-muted">
                        Tips: jika sudah ada mapping mutu (A/B/C/D), bisa tampilkan interpretasi otomatis di sini.
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-8">
            <div class="sa-card-clean h-100">
                <div class="p-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <div>
                            <div class="text-muted small text-uppercase" style="letter-spacing:.08em;">Nilai IKM Antar Instansi</div>
                            <div class="fw-bold">Grafik Ringkas</div>
                        </div>
                        <a href="#" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Lihat detail</a>
                    </div>

                    <div class="d-flex align-items-center justify-content-center rounded-4"
                         style="min-height: 190px; background:#f7f9fc; border:1px dashed #d8deea;">
                        {{-- ✅ Tambah canvas untuk Chart.js (tanpa mengubah layout) --}}
                        <div style="width:100%; height:190px; padding:12px;">
                            <canvas id="saChartInstansi" style="width:100%; height:100%;"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL DETAIL --}}
    <div id="detail-instansi" class="sa-card-clean mt-3">
        <div class="p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <div class="text-muted small text-uppercase" style="letter-spacing:.08em;">Detail Kinerja Tiap Instansi</div>
                    <div class="fw-bold">Daftar Instansi</div>
                </div>
                <div class="d-flex gap-2">
                    <button class="btn btn-sm btn-outline-secondary rounded-pill px-3">Export</button>
                    <button class="btn btn-sm btn-primary rounded-pill px-3">Tambah Instansi</button>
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

                    {{-- ✅ Tambah id tbody supaya JS bisa render data API --}}
                    <tbody id="saTableInstansiBody">
                        @foreach (['Disdukcapil', 'Dinkes', 'Disdik', 'Dinsos'] as $i => $nama)
                            <tr>
                                <td class="text-muted">{{ $i + 1 }}</td>
                                <td class="fw-semibold">{{ $nama }}</td>
                                <td>{{ number_format($skorIkm, 1, ',', '.') }}</td>
                                <td>{{ number_format(300, 0, ',', '.') }}</td>
                                <td>
                                    <span class="badge sa-badge-soft-success rounded-pill px-3 py-2">Aktif</span>
                                </td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary rounded-pill px-3">Lihat</button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>
@endsection
