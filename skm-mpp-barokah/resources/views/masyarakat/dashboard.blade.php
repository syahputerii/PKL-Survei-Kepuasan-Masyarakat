@extends('layouts.masyarakat')

@section('title', 'Dashboard')
@section('fullwidth')

@section('content')
<div class="landing-public-page-v2">

    {{-- HERO --}}
    <section class="lpv2-hero">
        <div class="lpv2-hero__shape lpv2-hero__shape--1"></div>
        <div class="lpv2-hero__shape lpv2-hero__shape--2"></div>
        <div class="lpv2-hero__overlay"></div>

        <div class="container lpv2-hero__container">
            <div class="row align-items-center g-4 lpv2-hero__row">
                <div class="col-lg-7">
                    <div class="lpv2-kicker lpv2-kicker--light">
                        Portal Resmi Survei Kepuasan Masyarakat
                    </div>

                    <h1 class="lpv2-hero__title">
                        Survei Kepuasan Masyarakat
                        <span>Mal Pelayanan Publik Barokah</span>
                    </h1>

                    <p class="lpv2-hero__desc">
                        Sistem Survei Kepuasan Masyarakat untuk menilai kualitas pelayanan publik.
                        Partisipasi Anda sangat berharga dalam membantu peningkatan mutu layanan
                        instansi pemerintah secara transparan, cepat, dan berkelanjutan.
                    </p>

                    <div class="lpv2-hero__actions">
                        <form action="{{ route('masyarakat.mulai-survei') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit"
                                    class="btn lpv2-btn-primary"
                                    id="btnMulaiSurvei">
                                Mulai Isi Survei
                            </button>
                        </form>

                        <a href="#ikm-section" class="btn lpv2-btn-outline">
                            Lihat Nilai IKM
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- IKM --}}
    <section id="ikm-section" class="lpv2-section lpv2-section--ikm-split">
        <div class="container lpv2-section__container">

            <div class="row align-items-center g-4 lpv2-section__row">
                <div class="col-lg-6">
                    <div class="lpv2-ikm-visual lpv2-ikm-visual--centered">
                        <div class="lpv2-ikm-photo-card"
                             style="background-image: url('{{ asset('img/mpp-barokah-interior.jpg') }}');">
                        </div>

                        <div class="lpv2-ikm-floating-circle lpv2-ikm-floating-circle--center">
                            <div id="ikmCircle" class="public-ikm-circle lpv2-ikm-circle">
                                <div class="public-ikm-circle__inner">
                                    <div class="public-ikm-circle__value" id="ikmValue">-</div>
                                    <div class="public-ikm-circle__label">Skor IKM</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-6">
                    <div class="lpv2-ikm-copy lpv2-ikm-copy--plain">

                        <h3 class="lpv2-ikm-copy__title lpv2-ikm-copy__title--dark">
                            Hasil survei mencerminkan pengalaman masyarakat terhadap kualitas layanan
                        </h3>

                        <p class="lpv2-ikm-copy__desc lpv2-ikm-copy__desc--dark">
                            Nilai ini diperoleh dari respons masyarakat yang telah mengikuti survei
                            pada periode aktif yang dipublikasikan.
                        </p>

                        <div class="row g-3 lpv2-public-meta-row">
                            <div class="col-md-4">
                                <div class="lpv2-stat-box lpv2-stat-box--light h-100">
                                    <div class="lpv2-stat-box__label lpv2-stat-box__label--dark">Total Responden</div>
                                    <div class="lpv2-stat-box__value lpv2-stat-box__value--dark" id="totalResponden">-</div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="lpv2-stat-box lpv2-stat-box--light h-100">
                                    <div class="lpv2-stat-box__label lpv2-stat-box__label--dark">Periode Aktif</div>
                                    <div class="lpv2-stat-box__value lpv2-stat-box__value--dark text-capitalize" id="publicPeriodeLabel">-</div>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="lpv2-stat-box lpv2-stat-box--light h-100">
                                    <div class="lpv2-stat-box__label lpv2-stat-box__label--dark">Dipublikasikan</div>
                                    <div class="lpv2-stat-box__value lpv2-stat-box__value--dark" id="publicPublishedAt">-</div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <form action="{{ route('masyarakat.mulai-survei') }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit"
                                        class="btn lpv2-btn-primary"
                                        id="btnMulaiSurveiBottom">
                                    Isi Survei Sekarang
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- INFORMASI --}}
    <section class="lpv2-section lpv2-section--info">
        <div class="container lpv2-section__container">
            <div class="lpv2-section-heading text-center">
                <h2 class="lpv2-section-heading__title">Survei Kepuasan Masyarakat</h2>
            </div>

            <div class="row g-4">
                <div class="col-md-4">
                    <div class="lpv2-info-box h-100">
                        <div class="lpv2-info-box__label">Jam Layanan Survei</div>
                        <div class="lpv2-info-box__main">Daring 24 jam / 7 hari</div>
                        <div class="lpv2-info-box__text">
                            Survei dapat diakses kapan saja melalui portal SKM, termasuk di luar jam operasional Mall Pelayanan Publik.
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="lpv2-info-box h-100">
                        <div class="lpv2-info-box__label">Kontak Resmi</div>
                        <div class="lpv2-info-box__main">(0511)4721000</div>
                        <div class="lpv2-info-box__text">
                            Layanan informasi dan bantuan pengisian survei pada hari dan jam kerja.
                            Email: dpmptspukab.banjar@gmail.com.
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="lpv2-info-box h-100">
                        <div class="lpv2-info-box__label">Lokasi Mall Pelayanan Publik</div>
                        <div class="lpv2-info-box__main">
                            Jalan Jendral Ahmad Yani Km.39 Gedung Juang No.21, Martapura, Kabupaten Banjar, Provinsi Kalimantan Selatan, Kode pos 70611, Indonesia.
                        </div>
                        <div class="lpv2-info-box__text">
                            Pengelola: Dinas Penanaman Modal dan Pelayanan Terpadu Satu Pintu Kabupaten Banjar (DPMPTSP).
                        </div>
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
    const ikmCircle = document.getElementById('ikmCircle');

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

        const ikmValueEl = document.getElementById('ikmValue');
        const totalRespondenEl = document.getElementById('totalResponden');
        const publicPeriodeLabelEl = document.getElementById('publicPeriodeLabel');
        const publicPublishedAtEl = document.getElementById('publicPublishedAt');

        if (ikmValueEl) ikmValueEl.innerText = ikmScore.toFixed(2);
        if (totalRespondenEl) totalRespondenEl.innerText = data.total_responden ?? '-';
        if (publicPeriodeLabelEl) publicPeriodeLabelEl.innerText = meta.periode_aktif ?? '-';
        if (publicPublishedAtEl) publicPublishedAtEl.innerText = formatDateOnly(meta.published_at);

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