@extends('layouts.masyarakat')

@section('title', 'Kritik & Saran')

@section('content')
<div class="mb-4 text-center">
    <div class="form-step-label mb-1">
        Langkah 4 dari 4
    </div>

    <h4 class="fw-bold mb-2">Kritik &amp; Saran</h4>
    <p class="text-muted mb-0">
        Sampaikan kritik dan saran Anda untuk peningkatan kualitas pelayanan.
    </p>
</div>

{{-- Nama instansi --}}
<div class="card card-hero mb-4">
    <h5 class="text-center mb-0" id="namaInstansiText">Memuat instansi...</h5>
</div>

<form id="formKritikSaran" action="#" method="post">
    @csrf

    {{-- Kepuasan keseluruhan --}}
    <div class="card card-hero mb-4">
        <h6 class="mb-2">
            Kepuasan Keseluruhan<span class="text-danger">*</span>
        </h6>

        <div class="star-rating mb-1" id="overallRatingStars">
            <span class="star" data-value="1">★</span>
            <span class="star" data-value="2">★</span>
            <span class="star" data-value="3">★</span>
            <span class="star" data-value="4">★</span>
            <span class="star" data-value="5">★</span>
        </div>

        <input type="hidden"
               name="kepuasan_keseluruhan"
               id="overallRatingInput"
               value="0">

        <div class="text-hint mt-1">
            Berikan penilaian kepuasan keseluruhan terhadap pelayanan.
        </div>

        <div id="overallError" class="feedback-error mt-1 d-none">
            Silakan pilih tingkat kepuasan keseluruhan terlebih dahulu.
        </div>
    </div>

    {{-- Kritik --}}
    <div class="card card-hero mb-4">
        <h6 class="mb-2">Kritik</h6>
        <textarea class="form-control"
                  id="kritik"
                  rows="4"
                  maxlength="500"
                  placeholder="Tulis kritik Anda (opsional)"></textarea>
        <div id="kritikCounter" class="feedback-counter mt-1">
            Kritik bersifat opsional 0/500 karakter
        </div>
    </div>

    {{-- Saran --}}
    <div class="card card-hero mb-4">
        <h6 class="mb-2">Saran</h6>
        <textarea class="form-control"
                  id="saran"
                  rows="4"
                  maxlength="500"
                  placeholder="Tulis saran Anda (opsional)"></textarea>
        <div id="saranCounter" class="feedback-counter mt-1">
            Saran bersifat opsional 0/500 karakter
        </div>
    </div>

    <div class="text-center">
        <button type="button"
                class="btn btn-primary-main"
                id="btnKirimSurvei">
            Kirim Survei
        </button>
    </div>
</form>

{{-- Modal Pop Up Sukses --}}
<div class="modal fade" id="successModal" tabindex="-1"
     aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-body text-center p-4">

                <div class="success-icon mb-3 mx-auto">
                    <span>✔</span>
                </div>

                <h4 class="fw-bold mb-3" id="successModalLabel">
                    Survei Berhasil Dikirim!
                </h4>
                <p class="mb-1">
                    Terima kasih atas partisipasi Anda dalam survei kepuasan masyarakat.
                </p>
                <p class="mb-3">
                    Masukan Anda sangat berharga untuk peningkatan kualitas pelayanan.
                </p>
                <div class="text-hint mb-4">
                    Silakan klik tombol di bawah ini untuk kembali ke halaman utama.
                </div>

                <a href="{{ route('masyarakat.dashboard') }}"
                   class="btn btn-primary-main w-100">
                    Tutup
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

  // ====== NAMA INSTANSI (ambil dari sessionStorage) ======
  const namaInstansiText = document.getElementById('namaInstansiText');
  const namaInstansi = sessionStorage.getItem('nama_instansi'); // <-- pastikan ini diset saat pilih instansi

  if (namaInstansiText) {
    namaInstansiText.textContent = namaInstansi ? namaInstansi : 'Instansi belum dipilih';
  }

  // ====== BINTANG KEPUASAN KESELURUHAN ======
  const starContainer = document.getElementById('overallRatingStars');
  const stars = starContainer ? starContainer.querySelectorAll('.star') : [];
  const ratingInput = document.getElementById('overallRatingInput');
  const overallError = document.getElementById('overallError');

  function setOverallRating(value) {
    stars.forEach(star => {
      const v = Number(star.dataset.value);
      star.classList.toggle('active', v <= value);
    });
    ratingInput.value = value;
  }

  stars.forEach(star => {
    star.addEventListener('click', function () {
      const value = Number(this.dataset.value);
      setOverallRating(value);
      overallError.classList.add('d-none');
    });
  });

  // ====== COUNTER ======
  const maxChars = 500;
  const kritik = document.getElementById('kritik');
  const saran = document.getElementById('saran');
  const kritikCounter = document.getElementById('kritikCounter');
  const saranCounter = document.getElementById('saranCounter');

  function updateCounter(textarea, counterEl, label) {
    if (!textarea || !counterEl) return;
    let val = textarea.value || '';
    if (val.length > maxChars) {
      val = val.substring(0, maxChars);
      textarea.value = val;
    }
    counterEl.textContent = `${label} ${val.length}/${maxChars} karakter`;
  }

  kritik?.addEventListener('input', () => updateCounter(kritik, kritikCounter, 'Kritik bersifat opsional'));
  saran?.addEventListener('input', () => updateCounter(saran, saranCounter, 'Saran bersifat opsional'));
  updateCounter(kritik, kritikCounter, 'Kritik bersifat opsional');
  updateCounter(saran, saranCounter, 'Saran bersifat opsional');

  // ====== SUBMIT ======
  const btnKirim = document.getElementById('btnKirimSurvei');
  const modalEl = document.getElementById('successModal');
  const bootstrapModal = modalEl ? new bootstrap.Modal(modalEl) : null;

  function getCsrfToken() {
    const meta = document.querySelector('meta[name="csrf-token"]');
    return meta ? meta.content : null;
  }

  btnKirim?.addEventListener('click', async function () {
    const ratingValue = Number(ratingInput.value || 0);

    // validasi rating wajib
    if (!ratingValue) {
      overallError.classList.remove('d-none');
      starContainer?.scrollIntoView({ behavior: 'smooth', block: 'center' });
      return;
    }

    // ambil data dari sessionStorage
    const jawaban = JSON.parse(sessionStorage.getItem('jawaban') || '[]');

    const idLayanan = Number(sessionStorage.getItem('id_layanan'));
    const idInstansi = Number(sessionStorage.getItem('id_instansi'));
    const idResponden = Number(sessionStorage.getItem('id_responden'));

    if (!idResponden || !idInstansi || !idLayanan) {
      alert('Data responden/instansi/layanan tidak ditemukan. Ulangi dari awal.');
      return;
    }

    if (!Array.isArray(jawaban) || jawaban.length === 0) {
      alert('Jawaban kosong. Ulangi dari halaman survei.');
      return;
    }

    // payload HARUS sesuai validasi backend
    const payload = {
      id_responden: idResponden,
      id_instansi: idInstansi,
      id_layanan: idLayanan,
      ikm_keseluruhan: ratingValue,
      kritik: kritik?.value || null,
      saran: saran?.value || null,
      jawaban: jawaban
    };

    // disable tombol biar tidak double submit
    btnKirim.disabled = true;
    btnKirim.textContent = 'Mengirim...';

    try {
      const res = await fetch('/api/survei/submit', {
          method: 'POST',
          credentials: 'same-origin', // 🔥 PENTING
          headers: {
              'Accept': 'application/json',
              'Content-Type': 'application/json',
              ...(getCsrfToken() ? { 'X-CSRF-TOKEN': getCsrfToken() } : {})
          },
          body: JSON.stringify(payload)
      });

      const json = await res.json().catch(() => ({}));

      if (!res.ok) {
        if (res.status === 422 && json?.errors) {
          const msg = Object.values(json.errors).flat().join('\n');
          alert(msg);
          return;
        }
        alert(json?.message || 'Gagal mengirim survei.');
        console.log('Response error:', json);
        return;
      }

      // sukses
      sessionStorage.clear();
      bootstrapModal?.show();

    } catch (err) {
      console.error(err);
      alert('Terjadi kesalahan jaringan/server.');
    } finally {
      btnKirim.disabled = false;
      btnKirim.textContent = 'Kirim Survei';
    }
  });

});
</script>
@endsection