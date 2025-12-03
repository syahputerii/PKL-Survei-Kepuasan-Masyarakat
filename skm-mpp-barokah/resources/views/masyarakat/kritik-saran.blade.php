@extends('layouts.masyarakat')

@section('title', 'Kritik & Saran')

@section('content')
<div class="mb-4">
    <h4 class="fw-bold text-center mb-3">Kritik &amp; Saran</h4>
    <p class="text-muted text-center">
        Sampaikan kritik dan saran Anda untuk peningkatan kualitas pelayanan
    </p>
</div>

<div class="card card-hero mb-4">
    <h5 class="text-center mb-0">[Nama Instansi]</h5>
</div>

<form action="#" method="post">
    @csrf

    <div class="card card-hero mb-4">
        <h6 class="mb-3">Kepuasan Keseluruhan*</h6>
        <div class="star-rating">
            <span class="star active">★</span>
            <span class="star active">★</span>
            <span class="star active">★</span>
            <span class="star active">★</span>
            <span class="star">★</span>
        </div>
        <div class="text-hint mt-2">
            Berikan penilaian kepuasan keseluruhan terhadap pelayanan
        </div>
    </div>

    <div class="card card-hero mb-4">
        <h6 class="mb-2">Kritik</h6>
        <textarea class="form-control" rows="4" maxlength="500"
                  placeholder="Tulis kritik Anda (opsional)"></textarea>
        <div class="text-hint mt-1">Kritik bersifat opsional 0/500 karakter</div>
    </div>

    <div class="card card-hero mb-4">
        <h6 class="mb-2">Saran</h6>
        <textarea class="form-control" rows="4" maxlength="500"
                  placeholder="Tulis saran Anda (opsional)"></textarea>
        <div class="text-hint mt-1">Saran bersifat opsional 0/500 karakter</div>
    </div>

    <div class="text-center">
    <button type="button"
            class="btn btn-primary-main"
            data-bs-toggle="modal"
            data-bs-target="#successModal">
        Kirim Survei
    </button>
</div>
</form>

{{-- Modal Pop Up Sukses --}}
<div class="modal fade" id="successModal" tabindex="-1" aria-labelledby="successModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4">
            <div class="modal-body text-center p-4">

                {{-- Icon centang hijau --}}
                <div class="success-icon mb-3 mx-auto">
                    <span>✔</span>
                </div>

                <h4 class="fw-bold mb-3" id="successModalLabel">Survei Berhasil Dikirim!</h4>
                <p class="mb-1">
                    Terima kasih atas partisipasi Anda dalam survei kepuasan masyarakat.
                </p>
                <p class="mb-3">
                    Masukan Anda sangat berharga untuk peningkatan kualitas pelayanan.
                </p>
                <div class="text-hint mb-4">
                    Silakan klik tombol di bawah ini untuk kembali ke halaman utama.
                </div>

                <a href="{{ route('masyarakat.dashboard') }}" class="btn btn-primary-main w-100">
                    Tutup
                </a>
            </div>
        </div>
    </div>
</div>
@endsection