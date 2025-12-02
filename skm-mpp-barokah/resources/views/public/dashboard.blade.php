@extends('layouts.public')

@section('title', 'Portal SKM')

@section('content')
<div class="text-center mb-4">
    <h4 class="fw-bold">Selamat Datang di Portal SKM</h4>
    <p class="text-muted mb-0">
        Sistem Survei Kepuasan Masyarakat untuk menilai kualitas pelayanan publik.
        Partisipasi Anda sangat berharga dalam meningkatkan kualitas pelayanan instansi pemerintah.
    </p>
</div>

<div class="card card-hero mb-4">
    <h5 class="text-center mb-1">Indeks Kepuasan Masyarakat</h5>
    <p class="text-center text-muted mb-4">
        Nilai rata-rata kepuasan masyarakat terhadap pelayanan publik
    </p>

    <div class="row justify-content-center mb-4">
        <div class="col-md-4 d-flex justify-content-center">
            <div class="circle-ikm d-flex align-items-center justify-content-center">
                <div class="text-center">
                    <div class="fw-bold fs-4">82,5</div>
                    <small class="text-muted">Skor IKM</small>
                </div>
            </div>
        </div>
    </div>

    <div class="row text-center g-3">
        <div class="col-md-4">
            <div class="p-3 bg-white rounded-3 shadow-sm">
                <div class="fw-semibold">Skor IKM</div>
                <div class="fs-5">82,5</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 bg-white rounded-3 shadow-sm">
                <div class="fw-semibold">Total Responden</div>
                <div class="fs-5">1.234</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="p-3 bg-white rounded-3 shadow-sm">
                <div class="fw-semibold">Update Terakhir</div>
                <div class="fs-6">05 September 2025</div>
            </div>
        </div>
    </div>
</div>

<div class="text-center mb-4">
    <a href="{{ route('public.data-responden') }}" class="btn btn-primary-main">
        Mulai Isi Survei
    </a>
    <div class="text-hint mt-2">
        Waktu Pengisian Survei 5 - 10 Menit
    </div>
</div>

<div class="info-bar mx-auto">
    <h6 class="fw-semibold mb-3">Informasi Penting</h6>
    <div class="row gy-3">
        <div class="col-md-4">
            <div class="d-flex align-items-start">
                <div class="me-2">🕒</div>
                <div>
                    <div class="fw-semibold">Survei tersedia 24/7</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="d-flex align-items-start">
                <div class="me-2">📧</div>
                <div>
                    <div class="fw-semibold">Email</div>
                    <div class="text-muted small">
                        dpmptsptukab.banjar@gmail.com
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="d-flex align-items-start">
                <div class="me-2">📞</div>
                <div>
                    <div class="fw-semibold">Telepon</div>
                    <div class="text-muted small">+62 511 4721000</div>
                </div>
            </div>
        </div>

        <div class="col-md-12 mt-2">
            <div class="d-flex align-items-start">
                <div class="me-2">📍</div>
                <div>
                    <div class="fw-semibold">Alamat</div>
                    <div class="text-muted small">
                        Jl. Jend. Ahmad Yani KM.40 No.6A, Cindai Alus, Kec. Martapura, Kabupaten Banjar
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection