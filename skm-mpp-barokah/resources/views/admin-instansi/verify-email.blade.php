{{-- resources/views/admin-instansi/verify-email.blade.php --}}
@extends('layouts.admin-instansi')

@section('title', 'Verifikasi Email')
@section('page-title', 'Verifikasi Email')

@section('content')
<style>
  :root{
    --ai-primary: #1d4ed8;
    --ai-secondary: #3b82f6;
    --ai-accent: #06b6d4;
    --ai-success: #10b981;
    --ai-warning: #f59e0b;
    --ai-danger: #ef4444;
    --ai-dark: #0f172a;
    --ai-text: #334155;
    --ai-muted: #64748b;
    --ai-border: rgba(148,163,184,.18);
    --ai-soft-bg: #f8fbff;
  }

  /* ============================================================
     HIDE SIDEBAR + TOPBAR
     ============================================================ */
  .sa-sidebar,
  .sidebar,
  aside,
  nav.sidebar,
  [data-sidebar],
  [data-sidebar-container]{
    display:none !important;
  }

  .sa-topbar,
  .topbar,
  header.sa-topbar,
  header.topbar,
  .navbar,
  nav.navbar,
  [data-topbar]{
    display:none !important;
  }

  .sa-content,
  .content-wrapper,
  .main-content,
  main,
  .app-content{
    margin-left:0 !important;
    padding-left:0 !important;
  }

  .sa-layout,
  .layout,
  .app-layout,
  .wrapper{
    padding-left:0 !important;
    margin-left:0 !important;
  }

  body{
    background:
      radial-gradient(circle at top left, rgba(59,130,246,.10), transparent 24%),
      radial-gradient(circle at bottom right, rgba(6,182,212,.08), transparent 22%),
      linear-gradient(180deg, #f5f9ff 0%, #eef5ff 100%);
  }

  .verify-wrap{
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    padding:24px 12px;
  }

  .verify-card{
    width:100%;
    max-width:580px;
    border:1px solid var(--ai-border);
    border-radius:24px;
    overflow:hidden;
    background:rgba(255,255,255,.92);
    box-shadow:0 20px 50px rgba(15,23,42,.10);
    backdrop-filter:blur(10px);
  }

  .verify-head{
    position:relative;
    overflow:hidden;
    padding:22px 22px 18px;
    background:
      radial-gradient(circle at top right, rgba(255,255,255,.22), transparent 30%),
      linear-gradient(135deg, #1d4ed8 0%, #2563eb 55%, #06b6d4 100%);
    color:#fff;
  }

  .verify-head::before{
    content:"";
    position:absolute;
    width:180px;
    height:180px;
    border-radius:50%;
    background:rgba(255,255,255,.08);
    top:-70px;
    right:-60px;
  }

  .verify-head::after{
    content:"";
    position:absolute;
    width:140px;
    height:140px;
    border-radius:50%;
    background:rgba(255,255,255,.06);
    bottom:-55px;
    left:-45px;
  }

  .verify-head > *{
    position:relative;
    z-index:2;
  }

  .verify-title{
    font-size:1.15rem;
    font-weight:800;
    margin-bottom:.2rem;
    letter-spacing:.1px;
  }

  .verify-subtitle{
    color:rgba(255,255,255,.88);
    font-size:.92rem;
    line-height:1.6;
  }

  .status-badge{
    display:inline-flex;
    align-items:center;
    gap:.35rem;
    padding:.48rem .82rem;
    border-radius:999px;
    background:rgba(255,255,255,.18);
    color:#fff;
    border:1px solid rgba(255,255,255,.22);
    font-size:.8rem;
    font-weight:700;
    white-space:nowrap;
  }

  .verify-body{
    padding:24px 22px 22px;
  }

  .verify-icon{
    width:74px;
    height:74px;
    border-radius:22px;
    display:flex;
    align-items:center;
    justify-content:center;
    background:linear-gradient(135deg, #dbeafe 0%, #bfdbfe 100%);
    color:var(--ai-primary);
    border:1px solid #bfdbfe;
    box-shadow:0 12px 24px rgba(37,99,235,.12);
    margin-bottom:16px;
  }

  .verify-icon i{
    font-size:30px;
  }

  .verify-text{
    color:var(--ai-text);
    line-height:1.7;
  }

  .email-pill{
    display:inline-flex;
    gap:.5rem;
    align-items:center;
    padding:.5rem .85rem;
    border-radius:999px;
    background:#eff6ff;
    border:1px solid #dbeafe;
    font-weight:700;
    color:#1e3a8a;
    box-shadow:0 6px 16px rgba(37,99,235,.06);
  }

  .verify-steps{
    margin-bottom:1rem;
    color:var(--ai-text);
    padding-left:1.2rem;
  }

  .verify-steps li + li{
    margin-top:.45rem;
  }

  .info-panel{
    border:none;
    border-radius:18px;
    background:linear-gradient(135deg, #f8fbff 0%, #eef6ff 100%);
    box-shadow:inset 0 0 0 1px #dbeafe;
    margin-bottom:1rem;
  }

  .info-panel .hint{
    color:var(--ai-muted);
    line-height:1.65;
  }

  .alert{
    border:none;
    border-radius:16px;
    padding:1rem 1.1rem;
    font-weight:600;
  }

  .alert-success{
    background:#dcfce7;
    color:#166534;
  }

  .alert-danger{
    background:#fee2e2;
    color:#991b1b;
  }

  .verify-actions{
    display:flex;
    gap:10px;
    flex-wrap:wrap;
    margin-top:14px;
  }

  .verify-actions form{
    margin:0;
  }

  .btn{
    border-radius:14px;
    font-weight:700;
    padding:.78rem 1rem;
  }

  .btn-primary-main{
    background:linear-gradient(135deg, #2563eb, #3b82f6);
    border:none;
    color:#fff;
    box-shadow:0 12px 24px rgba(37,99,235,.14);
  }

  .btn-primary-main:hover{
    background:linear-gradient(135deg, #1d4ed8, #2563eb);
    color:#fff;
  }

  .btn-elev{
    transition:all .25s ease;
  }

  .btn-elev:hover{
    transform:translateY(-2px);
  }

  .btn-light{
    background:#fff;
    border:1px solid #d7deea;
    color:#475569;
  }

  .btn-light:hover{
    background:#f8fafc;
    color:#1e293b;
    border-color:#cfd8e3;
  }

  .btn-outline-secondary{
    border:1px solid #d7deea;
    color:#475569;
    background:#fff;
  }

  .btn-outline-secondary:hover{
    background:#f8fafc;
    color:#1e293b;
    border-color:#cfd8e3;
  }

  .verify-note{
    color:var(--ai-muted);
    line-height:1.7;
    font-size:.93rem;
  }

  .verify-divider{
    height:1px;
    background:linear-gradient(90deg, transparent, rgba(148,163,184,.35), transparent);
    margin:1.4rem 0;
  }

  .hint{
    font-size:.92rem;
    color:var(--ai-muted);
  }

  @media (max-width: 767.98px){
    .verify-wrap{
      padding:18px 10px;
    }

    .verify-head,
    .verify-body{
      padding-left:18px;
      padding-right:18px;
    }

    .verify-title{
      font-size:1.02rem;
    }
  }
</style>

@php
  $admin = auth('admin_instansi')->user();
  $email = $admin->email ?? '-';
  $flashStatus = session('status') ?? session('message');
@endphp

<div class="verify-wrap">
  <div class="card verify-card">
    <div class="verify-head">
      <div class="d-flex align-items-start justify-content-between gap-2 flex-wrap">
        <div>
          <div class="verify-title">Verifikasi Email Diperlukan</div>
          <div class="verify-subtitle">
            Akun kamu sudah login, tetapi email belum diverifikasi.
          </div>
        </div>
        <span class="status-badge">
          <i class="bi bi-exclamation-circle"></i>
          Belum Verifikasi
        </span>
      </div>
    </div>

    <div class="verify-body">
      <div class="verify-icon">
        <i class="bi bi-envelope-check"></i>
      </div>

      <p class="verify-text mb-2">
        Kami sudah mengirimkan <b>tautan verifikasi</b> ke email:
      </p>

      <div class="mb-3">
        <span class="email-pill">
          <i class="bi bi-at"></i>
          {{ $email }}
        </span>
      </div>

      <ol class="verify-steps">
        <li>Buka inbox email kamu.</li>
        <li>Cari email verifikasi dari sistem ini.</li>
        <li>Klik tombol atau tautan verifikasi di dalam email.</li>
      </ol>

      <div class="alert info-panel mb-3">
        <div class="d-flex gap-2">
          <i class="bi bi-info-circle" style="margin-top:2px; color:#2563eb;"></i>
          <div>
            <div class="fw-semibold text-dark mb-1">Tidak menerima email?</div>
            <div class="hint">
              Cek folder <b>Spam/Junk</b> atau kirim ulang verifikasi dengan tombol di bawah.
              Kamu juga bisa menunggu 1–2 menit karena pengiriman email bisa sedikit tertunda.
            </div>
          </div>
        </div>
      </div>

      @if ($flashStatus)
        <div class="alert alert-success mb-3">
          <i class="bi bi-check-circle me-1"></i>
          {{ $flashStatus }}
        </div>
      @endif

      @if ($errors->any())
        <div class="alert alert-danger mb-3">
          <i class="bi bi-x-circle me-1"></i>
          {{ $errors->first() }}
        </div>
      @endif

      <div class="verify-actions">
        <form method="POST" action="{{ route('admin-instansi.verification.send') }}">
          @csrf
          <button type="submit" class="btn btn-primary-main btn-elev">
            <i class="bi bi-send me-1"></i> Kirim Ulang Verifikasi
          </button>
        </form>

        <form method="POST" action="{{ route('logout.admin_instansi') }}">
          @csrf
          <button type="submit" class="btn btn-light">
            <i class="bi bi-box-arrow-right me-1"></i> Logout
          </button>
        </form>

        <a href="{{ route('login') }}" class="btn btn-outline-secondary">
          <i class="bi bi-arrow-left me-1"></i> Kembali ke Login
        </a>
      </div>

      <div class="verify-divider"></div>

      <div class="verify-note">
        <b>Catatan:</b> Setelah email terverifikasi, kamu akan otomatis bisa mengakses halaman dashboard admin instansi.
        Jika setelah verifikasi kamu masih kembali ke halaman ini, coba logout lalu login kembali.
      </div>
    </div>
  </div>
</div>
@endsection