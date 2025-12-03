{{-- resources/views/super-admin/dashboard.blade.php --}}
@extends('layouts.super-admin')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard')

@section('content')
    @php
        $periode = request('periode', 'bulanan');
    @endphp

    {{-- FILTER PERIODE: kanan, di bawah topbar --}}
    <div class="d-flex justify-content-end mb-3">
        <form method="GET"
              action="{{ route('superadmin.dashboard') }}"
              class="d-flex align-items-center gap-2 small bg-white px-3 py-2 rounded-3 shadow-sm">
            <span class="text-muted">Filter Periode:</span>
            <select name="periode"
                    onchange="this.form.submit()"
                    class="form-select form-select-sm">
                <option value="harian"   {{ $periode === 'harian' ? 'selected' : '' }}>Harian</option>
                <option value="bulanan"  {{ $periode === 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                <option value="triwulan" {{ $periode === 'triwulan' ? 'selected' : '' }}>Triwulan</option>
            </select>
        </form>
    </div>

    {{-- KARTU-KARTU ATAS --}}
    <div class="row g-3 mb-4">
        {{-- Total Survei Dikirim --}}
        <div class="col-md-3">
            <div class="card card-hero h-100">
                <div class="small text-muted mb-1">Total Survei Dikirim</div>
                <div class="fs-4 fw-bold">1.234</div>
            </div>
        </div>

        {{-- Total IKM --}}
        <div class="col-md-3">
            <div class="card card-hero h-100">
                <div class="small text-muted mb-1">Total IKM</div>
                <div class="fs-4 fw-bold">82,5</div>
            </div>
        </div>

        {{-- Grafik Nilai IKM Antar Instansi (placeholder) --}}
        <div class="col-md-6">
            <div class="card card-hero h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <div class="small text-muted">Nilai IKM Antar Instansi</div>
                    <a href="#" class="btn btn-sm btn-outline-secondary">Lihat detail</a>
                </div>
                <div class="ikm-chart-placeholder d-flex align-items-center justify-content-center" style="min-height: 140px;">
                    <span class="small text-muted">
                        Area grafik (nantinya bisa pakai chart.js / lain)
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- TABEL DETAIL KINERJA TIAP INSTANSI --}}
    <div class="card card-hero">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h6 class="mb-0 text-uppercase small text-muted">Detail Kinerja Tiap Instansi</h6>
        </div>

        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                <tr>
                    <th style="width: 40px;">No</th>
                    <th>Nama Instansi</th>
                    <th style="width: 120px;">Nilai IKM</th>
                    <th style="width: 120px;">Total Survei</th>
                    <th style="width: 120px;">Status</th>
                    <th style="width: 120px;">Responden</th>
                </tr>
                </thead>
                <tbody>
                @foreach (['Disdukcapil', 'Dinkes', 'Disdik', 'Dinsos'] as $i => $nama)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td>{{ $nama }}</td>
                        <td>82,5</td>
                        <td>300</td>
                        <td>
                            <span class="badge bg-success-subtle text-success">Aktif</span>
                        </td>
                        <td>
                            <button class="btn btn-sm btn-outline-primary">
                                Lihat
                            </button>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection