@extends('layouts.masyarakat')

@section('title', 'Dashboard')

@section('content')
    {{-- TEKS SELAMAT DATANG --}}
    <div class="mb-4 text-center">
        <h4 class="fw-bold mb-1">Selamat Datang di Portal SKM</h4>
        <p class="text-muted mb-0">
            Sistem Survei Kepuasan Masyarakat untuk menilai kualitas pelayanan publik.
            Partisipasi Anda sangat berharga dalam meningkatkan kualitas pelayanan instansi pemerintah.
        </p>
    </div>

    {{-- BAGIAN INDEKS KEPUASAN MASYARAKAT DENGAN BACKGROUND FOTO --}}
    <div class="ikm-hero mb-4"
         style="background-image: url({{ asset('img/mpp-barokah-interior.jpg') }});">
        <div class="ikm-hero-overlay"></div>

        <div class="ikm-hero-content text-center">
            <h5 class="ikm-title mb-1">Indeks Kepuasan Masyarakat</h5>
            <p class="ikm-subtitle mb-4">
                Nilai rata-rata kepuasan masyarakat terhadap pelayanan publik
            </p>

            <div class="circle-ikm ikm-circle d-flex flex-column justify-content-center align-items-center mb-4">
                <div class="fs-2 fw-bold">82,5</div>
                <div class="ikm-circle-label small">Skor IKM</div>
            </div>

            <div class="row g-3 ikm-stats-row">
                <div class="col-md-4">
                    <div class="info-bar h-100 d-flex flex-column justify-content-center">
                        <div class="text-muted small mb-1">Skor IKM</div>
                        <div class="fw-semibold">82,5</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-bar h-100 d-flex flex-column justify-content-center">
                        <div class="text-muted small mb-1">Total Responden</div>
                        <div class="fw-semibold">1.234</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-bar h-100 d-flex flex-column justify-content-center">
                        <div class="text-muted small mb-1">Update Terakhir</div>
                        <div class="fw-semibold">05 September 2025</div>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                {{-- ✅ tombol mulai isi survei --}}
                <a href="{{ route('masyarakat.data-responden') }}"
                   class="btn btn-primary-main"
                   id="btnMulaiSurvei">
                    Mulai Isi Survei
                </a>
                <div class="text-hint mt-2 text-light">
                    Waktu pengisian survei sekitar 5–10 menit.
                </div>
            </div>
        </div>
    </div>

    {{-- INFORMASI PENTING --}}
    <div class="card card-hero">
        <h6 class="mb-3">Informasi Penting</h6>

        <div class="row g-4">
            <div class="col-md-4">
                <div class="d-flex">
                    <div class="me-3 mt-1">⏱️</div>
                    <div>
                        <div class="fw-semibold mb-1">Survei tersedia 24/7</div>
                        <div class="text-muted small">
                            Masyarakat dapat mengisi survei kapan saja sesuai kenyamanan.
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="d-flex">
                    <div class="me-3 mt-1">📧</div>
                    <div>
                        <div class="fw-semibold mb-1">Email</div>
                        <div class="text-muted small">
                            dpmptspkab.banjar@gmail.com
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="d-flex">
                    <div class="me-3 mt-1">📞</div>
                    <div>
                        <div class="fw-semibold mb-1">Telepon</div>
                        <div class="text-muted small">
                            +62 511 4721000
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12 mt-2">
                <div class="d-flex">
                    <div class="me-3 mt-1">📍</div>
                    <div>
                        <div class="fw-semibold mb-1">Alamat</div>
                        <div class="text-muted small">
                            Jl. Jend. Ahmad Yani KM.40 No.6A, Cindai Alus, Kec. Martapura, Kabupaten Banjar.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const btn = document.getElementById('btnMulaiSurvei');

        if (btn) {
            btn.addEventListener('click', function () {
                // tandai bahwa user benar-benar mulai survei dari dashboard
                sessionStorage.setItem('startedSurvey', '1');
            });
        }
    });
</script>
@endsection