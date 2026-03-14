{{-- resources/views/admin-instansi/verify-email.blade.php --}}
@extends('layouts.admin-instansi')

@section('title', 'Verifikasi Email')
@section('page-title', 'Verifikasi Email')

@section('content')
<style>
  /* ============================================================
     HIDE SIDEBAR + TOPBAR (tanpa ubah layout)
     ============================================================ */

  /* Umum (sering dipakai) */
  .sa-sidebar,
  .sidebar,
  aside,
  nav.sidebar,
  [data-sidebar],
  [data-sidebar-container]{
    display: none !important;
  }

  .sa-topbar,
  .topbar,
  header.sa-topbar,
  header.topbar,
  .navbar,
  nav.navbar,
  [data-topbar]{
    display: none !important;
  }

  /* Kalau layout pakai wrapper dengan padding kiri untuk sidebar */
  .sa-content,
  .content-wrapper,
  .main-content,
  main,
  .app-content{
    margin-left: 0 !important;
    padding-left: 0 !important;
  }

  /* Kalau layout punya container utama yang biasanya geser */
  .sa-layout,
  .layout,
  .app-layout,
  .wrapper{
    padding-left: 0 !important;
    margin-left: 0 !important;
  }

  /* ============================================================
     VERIFY UI
     ============================================================ */
  .verify-wrap{
    min-height: 100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding: 24px 12px;
  }
  .verify-card{
    width: 100%;
    max-width: 560px;
    border: 0;
    border-radius: 1rem;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0,0,0,.06);
  }
  .verify-head{
    padding: 18px 20px;
    background: #f7fbff;
    border-bottom: 1px solid rgba(0,0,0,.06);
  }
  .verify-body{
    padding: 20px;
  }
  .verify-icon{
    width: 64px;
    height: 64px;
    border-radius: 999px;
    display:flex;
    align-items:center;
    justify-content:center;
    background: #E9F4FF;
    color: #0B5ED7;
    border: 1px solid rgba(13,110,253,.15);
    margin-bottom: 12px;
  }
  .verify-actions{
    display:flex;
    gap:10px;
    flex-wrap: wrap;
    margin-top: 14px;
  }
  .verify-actions form{ margin:0; }
  .hint{
    font-size: .92rem;
    color: #6c757d;
  }
  .email-pill{
    display:inline-flex;
    gap:.5rem;
    align-items:center;
    padding:.35rem .7rem;
    border-radius: 999px;
    background:#fff;
    border:1px solid rgba(0,0,0,.08);
    font-weight:600;
    color:#212529;
  }
</style>

@php
  // ambil user dari guard admin (konsisten dengan project kamu)
  $admin = auth('admin_instansi')->user();
  $email = $admin->email ?? '-';

  // untuk status message, kadang Laravel pakai 'status'
  $flashStatus = session('status') ?? session('message');
@endphp

<div class="verify-wrap">
  <div class="card verify-card">
    <div class="verify-head">
      <div class="d-flex align-items-center justify-content-between gap-2">
        <div>
          <h5 class="mb-0 fw-semibold">Verifikasi Email Diperlukan</h5>
          <div class="hint">Akun kamu sudah login, tapi email belum terverifikasi.</div>
        </div>
        <span class="badge bg-warning text-dark">Belum Verifikasi</span>
      </div>
    </div>

    <div class="verify-body">
      <div class="verify-icon">
        <i class="bi bi-envelope-check" style="font-size: 28px;"></i>
      </div>

      <p class="mb-2">
        Kami sudah mengirimkan <b>tautan verifikasi</b> ke email:
      </p>

      <div class="mb-3">
        <span class="email-pill">
          <i class="bi bi-at"></i>
          {{ $email }}
        </span>
      </div>

      <ol class="mb-3">
        <li>Buka inbox email kamu.</li>
        <li>Cari email verifikasi dari sistem ini.</li>
        <li>Klik tombol/tautan verifikasi di dalam email.</li>
      </ol>

      <div class="alert alert-info border-0 rounded-3 mb-3">
        <div class="d-flex gap-2">
          <i class="bi bi-info-circle" style="margin-top:2px;"></i>
          <div>
            <div class="fw-semibold">Tidak menerima email?</div>
            <div class="hint">
              Cek folder <b>Spam/Junk</b> atau kirim ulang verifikasi dengan tombol di bawah.
              Kamu juga bisa menunggu 1–2 menit karena pengiriman email bisa sedikit tertunda.
            </div>
          </div>
        </div>
      </div>

      @if ($flashStatus)
        <div class="alert alert-success border-0 rounded-3 mb-3">
          <i class="bi bi-check-circle me-1"></i>
          {{ $flashStatus }}
        </div>
      @endif

      @if ($errors->any())
        <div class="alert alert-danger border-0 rounded-3 mb-3">
          <i class="bi bi-x-circle me-1"></i>
          {{ $errors->first() }}
        </div>
      @endif

      <div class="verify-actions">
        {{-- Kirim ulang email verifikasi --}}
        <form method="POST" action="{{ route('admin-instansi.verification.send') }}">
          @csrf
          <button type="submit" class="btn btn-primary-main btn-elev">
            <i class="bi bi-send me-1"></i> Kirim Ulang Verifikasi
          </button>
        </form>

        {{-- Logout --}}
        <form method="POST" action="{{ route('logout.admin_instansi') }}">
          @csrf
          <button type="submit" class="btn btn-light">
            <i class="bi bi-box-arrow-right me-1"></i> Logout
          </button>
        </form>

        {{-- Kembali ke login --}}
        <a href="{{ route('login') }}" class="btn btn-outline-secondary">
          <i class="bi bi-arrow-left me-1"></i> Kembali ke Login
        </a>
      </div>

      <hr class="my-4">

      <div class="hint">
        <b>Catatan:</b> Setelah email terverifikasi, kamu akan otomatis bisa mengakses halaman dashboard admin instansi.
        Jika setelah verifikasi kamu masih kembali ke halaman ini, coba logout lalu login kembali.
      </div>
    </div>
  </div>
</div>
@endsection