@extends('layouts.masyarakat')

@section('title', 'Survei Kepuasan Masyarakat')

@section('content')

@php
    $questions = [
        ['judul' => 'Waktu Pelayanan',
         'deskripsi' => 'Bagaimana pendapat Anda tentang kecepatan waktu dalam memberikan pelayanan?'],
        ['judul' => 'Prosedur Pelayanan',
         'deskripsi' => 'Bagaimana kemudahan prosedur yang harus Anda ikuti untuk mendapatkan pelayanan?'],
        ['judul' => 'Persyaratan Pelayanan',
         'deskripsi' => 'Apakah persyaratan pelayanan jelas dan mudah dipenuhi?'],
        ['judul' => 'Kejelasan Informasi',
         'deskripsi' => 'Sejauh mana informasi pelayanan disampaikan dengan jelas oleh petugas?'],
        ['judul' => 'Kedisiplinan Petugas',
         'deskripsi' => 'Bagaimana kedisiplinan petugas dalam memberikan pelayanan?'],
        ['judul' => 'Sikap & Keramahan Petugas',
         'deskripsi' => 'Bagaimana sikap, keramahan, dan kesopanan petugas dalam melayani Anda?'],
        ['judul' => 'Kemampuan Petugas',
         'deskripsi' => 'Bagaimana kemampuan petugas dalam menjawab pertanyaan dan membantu menyelesaikan keperluan Anda?'],
        ['judul' => 'Kenyamanan Fasilitas',
         'deskripsi' => 'Bagaimana kenyamanan ruang pelayanan, fasilitas, dan sarana prasarana yang tersedia?'],
        ['judul' => 'Keadilan Pelayanan',
         'deskripsi' => 'Apakah pelayanan sudah adil tanpa membeda-bedakan pengguna layanan?'],
        ['judul' => 'Kepastian Biaya',
         'deskripsi' => 'Apakah biaya pelayanan jelas, wajar, dan sesuai informasi?'],
    ];

    $totalQuestions = count($questions);
@endphp

<div class="mb-4">
    <h4 class="fw-bold text-center mb-2">Survei Kepuasan Masyarakat</h4>
    <p class="text-muted text-center mb-1">
        Berikan penilaian Anda terhadap kualitas pelayanan dengan memberikan rating bintang 1–5.
    </p>
    <p class="text-muted text-center small mb-0">
        <span class="text-danger">*</span> Semua pertanyaan wajib diisi sebelum melanjutkan.
    </p>
</div>

{{-- Nama instansi --}}
<div class="card card-hero mb-4 text-center">
    <h6 class="mb-1 text-muted">Instansi</h6>
    <h5 class="mb-0">[Nama Instansi]</h5>
</div>

{{-- Jenis layanan --}}
<div class="card card-hero mb-4">
    <h6 class="mb-2">
        Jenis Layanan yang Anda Terima
        <span class="text-danger">*</span>
    </h6>

    <select class="form-select" name="layanan" id="layananSelect">
        <option value="" selected disabled>
            Pilih layanan yang baru saja Anda terima atau sedang diproses
        </option>
        <option value="ktp">Pengurusan KTP</option>
        <option value="izin_usaha">Pengurusan Izin Usaha</option>
        <option value="konsultasi">Layanan Konsultasi</option>
    </select>
    <div class="text-hint mt-2">
        Pilih jenis layanan yang paling sesuai dengan keperluan Anda.
    </div>
</div>

{{-- Keterangan penilaian --}}
<div class="card card-hero mb-4">
    <h6 class="mb-3">Keterangan Penilaian:</h6>
    <div class="d-flex flex-wrap justify-content-between text-center small text-muted">
        <div class="flex-fill">★ Sangat Tidak Puas</div>
        <div class="flex-fill">★★ Tidak Puas</div>
        <div class="flex-fill">★★★ Cukup Puas</div>
        <div class="flex-fill">★★★★ Puas</div>
        <div class="flex-fill">★★★★★ Sangat Puas</div>
    </div>
</div>

{{-- 10 pertanyaan --}}
@foreach ($questions as $index => $q)
    <div class="card card-hero mb-4">
        <div class="d-flex align-items-start mb-3">
            <span class="badge bg-dark rounded-pill me-2">{{ $index + 1 }}</span>
            <div>
                <div class="fw-semibold">
    {{ $q['judul'] }}
    <span class="text-danger">*</span>
</div>
                <div class="text-muted small">
                    {{ $q['deskripsi'] }}
                </div>
            </div>
        </div>

        {{-- rating bintang interaktif --}}
        <div class="star-rating mb-2" data-question-index="{{ $index }}">
            <span class="star" data-value="1">★</span>
            <span class="star" data-value="2">★</span>
            <span class="star" data-value="3">★</span>
            <span class="star" data-value="4">★</span>
            <span class="star" data-value="5">★</span>
        </div>

        {{-- nilai tersimpan (buat backend nanti) --}}
        <input type="hidden"
               name="rating[{{ $index }}]"
               class="rating-input"
               value="0">

        <span class="badge bg-secondary-subtle border border-secondary text-secondary rating-label">
            Belum dinilai
        </span>
    </div>
@endforeach

{{-- Progress survei --}}
<div class="card card-hero mb-4">
    <div class="d-flex justify-content-between mb-2">
        <span>Progress Survei</span>
        <span class="small text-muted" data-progress-label>0/{{ $totalQuestions }}</span>
    </div>
    <div class="progress-container">
        <div class="progress-bar-inner" data-progress-bar style="width: 0%;"></div>
    </div>
</div>

<div class="text-center mb-5">
    {{-- kasih id supaya bisa ditangkap JS --}}
    <a href="{{ route('masyarakat.kritik-saran') }}"
       class="btn btn-primary-main"
       id="btnNextSurvey">
        Lanjut ke kritik &amp; saran
    </a>
</div>
@endsection

{{-- SCRIPT VALIDASI FRONT-END --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const btnNext   = document.getElementById('btnNextSurvey');
        const layanan   = document.getElementById('layananSelect');
        const ratingEls = document.querySelectorAll('.rating-input');

        if (!btnNext) return;

        btnNext.addEventListener('click', function (e) {
            let pesan = '';

            // cek layanan
            if (!layanan || !layanan.value) {
                pesan += '- Silakan pilih jenis layanan terlebih dahulu.\n';
            }

            // cek semua rating
            const adaBelumDinilai = Array.from(ratingEls).some(function (el) {
                return Number(el.value) === 0;
            });

            if (adaBelumDinilai) {
                pesan += '- Silakan beri penilaian bintang untuk semua pertanyaan.\n';
            }

            if (pesan !== '') {
                e.preventDefault(); // cegah pindah halaman
                alert('Form survei belum lengkap:\n\n' + pesan);
            }
            // kalau pesan kosong -> tidak di preventDefault, link jalan normal
        });
    });
</script>