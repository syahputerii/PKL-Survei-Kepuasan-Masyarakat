@extends('layouts.masyarakat')

@section('title', 'Dashboard')

@section('content')
    {{-- TEKS SELAMAT DATANG --}}
    <div class="mb-4 text-center">
        <h4 class="fw-bold mb-1">Selamat Datang di Survei Kepuasan Masyarakat Mal Pelayanan Publik Barokah</h4>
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
                <div class="fs-2 fw-bold" id="ikmValue">-</div>
                <div class="ikm-circle-label small">Skor IKM</div>
            </div>

            <div class="row g-3 ikm-stats-row">
                <div class="col-md-4">
                    <div class="info-bar h-100 d-flex flex-column justify-content-center">
                        <div class="text-muted small mb-1">Skor IKM</div>
                        <div class="fw-semibold" id="ikmSmall">-</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-bar h-100 d-flex flex-column justify-content-center">
                        <div class="text-muted small mb-1">Total Responden</div>
                        <div class="fw-semibold" id="totalResponden">-</div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="info-bar h-100 d-flex flex-column justify-content-center">
                        <div class="text-muted small mb-1">Update Terakhir</div>
                        <div class="fw-semibold" id="lastUpdate">-</div>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('masyarakat.data-responden') }}"
                   class="btn btn-primary-main"
                   id="btnMulaiSurvei">
                    Mulai Isi Survei
                </a>

                <div class="text-hint mt-2 text-light">
                    Waktu pengisian survei sekitar 5–10 menit.
                </div>

                <div class="small text-light mt-2">
                    Periode publik aktif:
                    <span id="publicPeriodeLabel" class="fw-semibold">-</span>
                    <span class="mx-1">•</span>
                    Dipublikasikan:
                    <span id="publicPublishedAt" class="fw-semibold">-</span>
                </div>
            </div>
        </div>
    </div>

    {{-- INFORMASI LAYANAN SURVEI --}}
    <div class="card card-hero card-info mt-3">
        <div class="card-info-header">
            <div>
                <div class="card-info-title">
                    Informasi Layanan Survei Kepuasan Masyarakat
                </div>
                <p class="card-info-subtitle mb-0">
                    Portal resmi Survei Kepuasan Masyarakat Mall Pelayanan Publik Barokah Kabupaten Banjar.
                </p>
            </div>
        </div>

        <div class="row gy-4 info-grid-row">
            <div class="col-md-4">
                <div class="info-item">
                    <span class="info-label">Jam Layanan Survei</span>
                    <p class="info-main mb-1">Daring 24 jam / 7 hari</p>
                    <p class="info-sub mb-0">
                        Survei dapat diakses kapan saja melalui portal SKM, termasuk di luar jam operasional Mall Pelayanan Publik.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-item">
                    <span class="info-label">Kontak Resmi</span>
                    <p class="info-main mb-1">+62 511 4721000</p>
                    <p class="info-sub mb-0">
                        Layanan informasi dan bantuan pengisian survei pada hari dan jam kerja.
                        Email: dpmptspkab.banjar@gmail.com.
                    </p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="info-item">
                    <span class="info-label">Lokasi Mall Pelayanan Publik</span>
                    <p class="info-main mb-1">
                        Jl. Jend. Ahmad Yani KM.40 No.6A, Cindai Alus, Kec. Martapura, Kabupaten Banjar.
                    </p>
                    <p class="info-sub mb-0">
                        Pengelola: Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu Kabupaten Banjar (DPMPTSP).
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', async function () {

    const btn = document.getElementById('btnMulaiSurvei');
    if (btn) {
        btn.addEventListener('click', function () {
            sessionStorage.setItem('startedSurvey', '1');
        });
    }

    function formatDateOnly(value) {
        if (!value) return '-';

        const date = new Date(value);
        if (Number.isNaN(date.getTime())) return value;

        return date.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'long',
            year: 'numeric'
        });
    }

    try {
        const res = await fetch('/api/dashboard', {
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json'
            }
        });

        if (!res.ok) {
            throw new Error(`HTTP ${res.status}`);
        }

        const data = await res.json();
        const meta = data.meta || {};

        document.getElementById('ikmValue').innerText = Number(data.ikm ?? 0).toFixed(2);
        document.getElementById('ikmSmall').innerText = Number(data.ikm ?? 0).toFixed(2);
        document.getElementById('totalResponden').innerText = data.total_responden ?? '-';

        document.getElementById('lastUpdate').innerText = formatDateOnly(data.last_update);
        document.getElementById('publicPeriodeLabel').innerText = meta.periode_aktif ?? '-';
        document.getElementById('publicPublishedAt').innerText = formatDateOnly(meta.published_at);

    } catch (err) {
        console.error('Gagal memuat data dashboard:', err);
    }
});
</script>
@endsection