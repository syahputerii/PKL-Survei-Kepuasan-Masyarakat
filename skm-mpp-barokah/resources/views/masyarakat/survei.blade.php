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

{{-- HEADER --}}
<div class="mb-4 text-center">
    <div class="form-step-label mb-1">Langkah 3 dari 4</div>
    <h4 class="fw-bold mb-1">Survei Kepuasan Masyarakat</h4>
    <p class="survey-subtitle mb-0">
        Berikan penilaian Anda terhadap kualitas pelayanan dengan memberikan rating bintang 1–5
        pada setiap pertanyaan berikut. Nilai 1 menunjukkan <strong>sangat tidak puas</strong>,
        sedangkan nilai 5 menunjukkan <strong>sangat puas</strong>.
    </p>
    <p class="survey-note-required mt-1 mb-0">
        <span class="text-danger">*</span> Semua pertanyaan wajib diisi sebelum melanjutkan ke kritik dan saran.
    </p>
</div>

{{-- INSTANSI & JENIS LAYANAN (VERTIKAL) --}}
<div class="card card-hero survey-meta-card mb-4">
    <div class="mb-3">
        <div class="survey-meta-label">Instansi</div>
        <div class="survey-meta-value">
            [Nama Instansi]
        </div>
    </div>

    <div>
        <label class="form-label mb-1" for="layananSelect">
            Jenis Layanan yang Anda Terima <span class="text-danger">*</span>
        </label>
        <select class="form-select" name="layanan" id="layananSelect">
            <option value="" selected disabled>
                Pilih layanan yang baru saja Anda terima atau sedang diproses
            </option>
            <option value="ktp">Pengurusan KTP</option>
            <option value="izin_usaha">Pengurusan Izin Usaha</option>
            <option value="konsultasi">Layanan Konsultasi</option>
        </select>

        {{-- teks bantuan normal --}}
        <div class="survey-help-text mt-1" id="layananHelp">
            Pilih jenis layanan yang paling sesuai dengan keperluan Anda.
        </div>

        {{-- pesan error khusus field layanan --}}
        <div id="layananError" class="survey-field-error d-none">
            Silakan pilih jenis layanan terlebih dahulu.
        </div>
    </div>
</div>

{{-- KETERANGAN PENILAIAN --}}
<div class="card card-hero survey-legend-card mb-4">
    <div class="survey-legend-label">Keterangan Penilaian</div>
    <div class="survey-legend-list">
        <div class="survey-legend-item">
            <span class="survey-legend-stars">★☆☆☆☆</span>
            <span>Sangat Tidak Puas</span>
        </div>
        <div class="survey-legend-item">
            <span class="survey-legend-stars">★★☆☆☆</span>
            <span>Tidak Puas</span>
        </div>
        <div class="survey-legend-item">
            <span class="survey-legend-stars">★★★☆☆</span>
            <span>Cukup Puas</span>
        </div>
        <div class="survey-legend-item">
            <span class="survey-legend-stars">★★★★☆</span>
            <span>Puas</span>
        </div>
        <div class="survey-legend-item">
            <span class="survey-legend-stars">★★★★★</span>
            <span>Sangat Puas</span>
        </div>
    </div>
</div>

{{-- 10 PERTANYAAN --}}
@foreach ($questions as $index => $q)
    <div class="card card-hero survey-question-card">
        <div class="d-flex align-items-start mb-3">
            <span class="badge bg-dark rounded-pill me-2">{{ $index + 1 }}</span>
            <div>
                <div class="survey-question-title">
                    {{ $q['judul'] }} <span class="text-danger">*</span>
                </div>
                <div class="survey-question-text">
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

        <span class="badge bg-secondary-subtle border border-secondary text-secondary rating-label"
              data-rating-label="{{ $index }}">
            Belum dinilai
        </span>
    </div>
@endforeach

{{-- PROGRESS SURVEI --}}
<div class="card card-hero survey-progress-summary mb-3">
    <div class="survey-progress-header">
        <span class="survey-progress-label">Progress Survei</span>
        <span class="survey-progress-count" data-progress-label>
            0/{{ $totalQuestions }} pertanyaan
        </span>
    </div>
    <div class="progress-container">
        <div class="progress-bar-inner" data-progress-bar style="width: 0%;"></div>
    </div>
</div>

{{-- pesan error global (tanpa pop-up) --}}
<div id="surveyError" class="form-error-global text-center d-none">
    {{-- diisi via JavaScript --}}
</div>

<div class="text-center mt-3 mb-5">
    <a href="{{ route('masyarakat.kritik-saran') }}"
       class="btn btn-primary-main"
       id="btnNextSurvey">
        Lanjut ke kritik &amp; saran
    </a>
</div>
@endsection

{{-- SCRIPT FRONT-END --}}
@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const btnNext       = document.getElementById('btnNextSurvey');
        const layanan       = document.getElementById('layananSelect');
        const layananError  = document.getElementById('layananError');
        const ratingEls     = document.querySelectorAll('.rating-input');
        const questionCards = document.querySelectorAll('.survey-question-card');
        const errorBox      = document.getElementById('surveyError');

        const total         = {{ $totalQuestions }};
        const progressLabel = document.querySelector('[data-progress-label]');
        const progressBar   = document.querySelector('[data-progress-bar]');

        // === HANDLE KLIK BINTANG ===
        document.querySelectorAll('.star-rating').forEach(function (container) {
            const qIndex = container.getAttribute('data-question-index');

            container.querySelectorAll('.star').forEach(function (star) {
                star.addEventListener('click', function () {
                    const value = Number(this.getAttribute('data-value'));

                    // aktifkan bintang sampai nilai yang dipilih
                    container.querySelectorAll('.star').forEach(function (s) {
                        const v = Number(s.getAttribute('data-value'));
                        s.classList.toggle('active', v <= value);
                    });

                    // simpan di input hidden
                    const hidden = document.querySelectorAll('.rating-input')[qIndex];
                    if (hidden) hidden.value = value;

                    // update label di bawah pertanyaan
                    const label = document.querySelector('[data-rating-label="' + qIndex + '"]');
                    if (label) {
                        label.textContent = 'Terisi: ' + value + ' / 5';
                        label.classList.remove('text-secondary');
                    }

                    // kalau di-card ini sebelumnya error, hilangkan highlight
                    const card = questionCards[qIndex];
                    if (card) {
                        card.classList.remove('error');
                    }

                    updateProgress();
                    clearGlobalErrorIfComplete();
                });
            });
        });

        // === UPDATE PROGRESS GLOBAL ===
        function updateProgress() {
            const filled = Array.from(ratingEls).filter(function (el) {
                return Number(el.value) > 0;
            }).length;

            if (progressLabel) {
                progressLabel.textContent = filled + '/' + total + ' pertanyaan';
            }
            if (progressBar) {
                const percent = total > 0 ? (filled / total) * 100 : 0;
                progressBar.style.width = percent + '%';
            }
        }

        // hilangkan pesan error global kalau semua sudah lengkap
        function clearGlobalErrorIfComplete() {
            const adaBelumDinilai = Array.from(ratingEls).some(function (el) {
                return Number(el.value) === 0;
            });

            if (layanan && layanan.value && !adaBelumDinilai && errorBox) {
                errorBox.classList.add('d-none');
                errorBox.textContent = '';
            }
        }

        if (!btnNext) return;

        // === VALIDASI TANPA POP-UP ===
        btnNext.addEventListener('click', function (e) {
            // reset state error dulu
            if (layananError) {
                layananError.classList.add('d-none');
            }
            if (errorBox) {
                errorBox.classList.add('d-none');
                errorBox.textContent = '';
            }
            questionCards.forEach(function (card) {
                card.classList.remove('error');
            });

            // 1. cek jenis layanan
            if (!layanan || !layanan.value) {
                e.preventDefault();

                if (layananError) {
                    layananError.classList.remove('d-none');
                }
                if (errorBox) {
                    errorBox.textContent = 'Form survei belum lengkap. Silakan pilih jenis layanan yang Anda terima.';
                    errorBox.classList.remove('d-none');
                }

                layanan.scrollIntoView({ behavior: 'smooth', block: 'center' });
                layanan.focus();
                return; // stop di sini
            }

            // 2. cek pertanyaan yang belum dinilai
            const ratingArray = Array.from(ratingEls);
            const unansweredIndexes = [];

            ratingArray.forEach(function (el, idx) {
                if (Number(el.value) === 0) {
                    unansweredIndexes.push(idx);
                }
            });

            if (unansweredIndexes.length > 0) {
                e.preventDefault();

                // tandai kartu-kartu yang belum diisi
                unansweredIndexes.forEach(function (idx) {
                    const card = questionCards[idx];
                    if (card) {
                        card.classList.add('error');
                    }
                });

                if (errorBox) {
                    errorBox.textContent =
                        'Form survei belum lengkap. Silakan beri penilaian bintang pada semua pertanyaan. ' +
                        'Kartu yang diberi garis merah menandakan pertanyaan yang belum dinilai.';
                    errorBox.classList.remove('d-none');
                }

                // scroll ke pertanyaan pertama yang belum diisi
                const targetQuestion = document.querySelector(
                    '.star-rating[data-question-index="' + unansweredIndexes[0] + '"]'
                );
                if (targetQuestion) {
                    targetQuestion.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            }
            // kalau semua lengkap → tidak di preventDefault, link jalan normal
        });
    });
</script>
@endsection