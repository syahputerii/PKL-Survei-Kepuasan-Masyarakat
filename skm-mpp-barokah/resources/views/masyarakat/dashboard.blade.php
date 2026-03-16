@extends('layouts.masyarakat')

@section('title', 'Dashboard')

@section('content')
<div class="public-dashboard-page">

    {{-- HERO PORTAL --}}
    <section class="public-hero-card mb-4">
        <div class="public-hero-card__badge">Portal Resmi SKM</div>

        <h1 class="public-hero-card__title">
            Selamat Datang di Survei Kepuasan Masyarakat Mal Pelayanan Publik Barokah
        </h1>

        <p class="public-hero-card__desc mb-0">
            Sistem Survei Kepuasan Masyarakat untuk menilai kualitas pelayanan publik.
            Partisipasi Anda sangat berharga dalam meningkatkan kualitas pelayanan instansi pemerintah.
        </p>
    </section>

    {{-- HERO IKM --}}
    <section class="public-ikm-hero mb-4"
             style="background-image: url('{{ asset('img/mpp-barokah-interior.jpg') }}');">
        <div class="public-ikm-hero__overlay"></div>

        <div class="public-ikm-hero__content text-center">
            <div class="public-ikm-hero__badge">Indeks Kepuasan Masyarakat</div>

            <h2 class="public-ikm-hero__title">
                Nilai Kepuasan Pelayanan Publik
            </h2>

            <p class="public-ikm-hero__subtitle">
                Nilai rata-rata kepuasan masyarakat terhadap pelayanan publik
            </p>

            <div id="ikmCircle" class="public-ikm-circle mb-4">
                <div class="public-ikm-circle__inner">
                    <div class="public-ikm-circle__value" id="ikmValue">-</div>
                    <div class="public-ikm-circle__label">Skor IKM</div>
                </div>
            </div>

            <div class="row g-3 public-ikm-stats-row">
                <div class="col-md-4">
                    <div class="public-ikm-stat-card">
                        <div class="public-ikm-stat-card__label">Total Responden</div>
                        <div class="public-ikm-stat-card__value" id="totalResponden">-</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="public-ikm-stat-card">
                        <div class="public-ikm-stat-card__label">Periode Aktif</div>
                        <div class="public-ikm-stat-card__value text-capitalize" id="publicPeriodeLabel">-</div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="public-ikm-stat-card">
                        <div class="public-ikm-stat-card__label">Dipublikasikan</div>
                        <div class="public-ikm-stat-card__value" id="publicPublishedAt">-</div>
                    </div>
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('masyarakat.data-responden') }}"
                   class="btn btn-primary-main public-ikm-btn"
                   id="btnMulaiSurvei">
                    Mulai Isi Survei
                </a>

                <div class="public-ikm-note mt-2">
                    Waktu pengisian survei sekitar 5–10 menit.
                </div>
            </div>
        </div>
    </section>

    {{-- INFORMASI LAYANAN --}}
    <section class="public-info-card">

        <div class="public-info-card__head">
            <h3 class="public-info-card__title">
                Informasi Layanan Survei Kepuasan Masyarakat
            </h3>
            <p class="public-info-card__subtitle mb-0">
                Portal resmi Survei Kepuasan Masyarakat Mall Pelayanan Publik Barokah Kabupaten Banjar.
            </p>
        </div>

        <div class="public-info-card__divider"></div>

        <div class="row g-3">
            <div class="col-md-4">
                <div class="public-info-mini-card h-100">
                    <div class="public-info-mini-card__label">Jam Layanan Survei</div>
                    <div class="public-info-mini-card__main">Daring 24 jam / 7 hari</div>
                    <div class="public-info-mini-card__text">
                        Survei dapat diakses kapan saja melalui portal SKM, termasuk di luar jam operasional Mall Pelayanan Publik.
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="public-info-mini-card h-100">
                    <div class="public-info-mini-card__label">Kontak Resmi</div>
                    <div class="public-info-mini-card__main">+62 511 4721000</div>
                    <div class="public-info-mini-card__text">
                        Layanan informasi dan bantuan pengisian survei pada hari dan jam kerja.
                        Email: dpmptspkab.banjar@gmail.com.
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="public-info-mini-card h-100">
                    <div class="public-info-mini-card__label">Lokasi Mall Pelayanan Publik</div>
                    <div class="public-info-mini-card__main">
                        Jl. Jend. Ahmad Yani KM.40 No.6A, Cindai Alus, Kec. Martapura, Kabupaten Banjar.
                    </div>
                    <div class="public-info-mini-card__text">
                        Pengelola: Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu Kabupaten Banjar (DPMPTSP).
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', async function () {

    const btn = document.getElementById('btnMulaiSurvei');
    const ikmCircle = document.getElementById('ikmCircle');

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

    function getIkmClass(score) {
        const nilai = Number(score || 0);

        if (nilai >= 88) return 'ikm-excellent';
        if (nilai >= 76) return 'ikm-good';
        if (nilai >= 65) return 'ikm-fair';
        return 'ikm-poor';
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
        const ikmScore = Number(data.ikm ?? 0);

        document.getElementById('ikmValue').innerText = ikmScore.toFixed(2);
        document.getElementById('totalResponden').innerText = data.total_responden ?? '-';
        document.getElementById('publicPeriodeLabel').innerText = meta.periode_aktif ?? '-';
        document.getElementById('publicPublishedAt').innerText = formatDateOnly(meta.published_at);

        if (ikmCircle) {
            ikmCircle.classList.remove('ikm-excellent', 'ikm-good', 'ikm-fair', 'ikm-poor');
            ikmCircle.classList.add(getIkmClass(ikmScore));
        }

    } catch (err) {
        console.error('Gagal memuat data dashboard:', err);
    }
});
</script>
@endsection