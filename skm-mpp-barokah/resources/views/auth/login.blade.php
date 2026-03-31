<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | Survei Kepuasan Masyarakat</title>

  <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('img/logo-dpmptsp.png') }}">
  <link rel="shortcut icon" href="{{ asset('img/logo-dpmptsp.png') }}">
  <link rel="apple-touch-icon" href="{{ asset('img/logo-dpmptsp.png') }}">

  @vite('resources/css/auth.css')

  <style>
    /* Hilangkan garis biru */
    .line { display: none !important; }

    /* Buat layout lebih "fit" */
    .wrap { padding: 18px 18px 22px; }
    .panel { padding: 34px 36px; }

    /* Kalau tinggi layar kecil, kurangi padding supaya tombol tidak ketutup */
    @media (max-height: 760px) {
      .panel { padding: 26px 26px; }
      .grid { min-height: 480px; }
    }

    /* Saat lock: semua input disabled terlihat jelas */
    .is-locked .btn-login { opacity: .55; cursor: not-allowed; }
    .is-locked input, .is-locked button.pwbtn { opacity: .7; cursor: not-allowed; }
    .is-locked a.forgot { pointer-events: none; opacity: .6; }

    /* Box lock warna khusus */
    .errorbox.lockbox{
      background:#fff7ed;
      color:#9a3412;
      border-color:#fed7aa;
    }

    /* Biar tombol tidak "ketutup" kalau ada overflow kecil */
    .panel { overflow: hidden; }
    .panel-inner { height: 100%; display: flex; flex-direction: column; }
    form { display:flex; flex-direction:column; gap: 0; }
    .btn-login { margin-top: 8px; }
  </style>
</head>
<body>

@php
  // retryAfter dikirim dari controller (atau session saat POST balik)
  $retryAfter = (int) (session('retry_after') ?? ($retryAfter ?? 0));
@endphp

<header class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      <img src="{{ asset('img/logo-dpmptsp.png') }}"
           alt="Logo DPMPTSP Kabupaten Banjar"
           style="height:34px;width:auto;margin-right:10px;vertical-align:middle;">
      <span class="brand-title">Survei Kepuasan Masyarakat</span>
    </div>
    <div class="topbar-date">
      {{ now()->locale('id')->translatedFormat('l, d F Y') }}
    </div>
  </div>
</header>

<main class="wrap">
  <section class="shell">
    <div class="grid" id="loginWrap">
      <div class="panel" id="loginPanel">
        <div class="panel-inner">
          <h1 class="title">LOGIN PORTAL ADMIN</h1>
          <p class="subtitle">
            Silakan login menggunakan akun <b>Super Admin</b> atau <b>Admin Instansi</b>.
          </p>

          {{-- ✅ Error cukup SEKALI di atas --}}
          @if ($errors->any())
            <div class="errorbox">
              {{ $errors->first() }}
            </div>
          @endif

          @if (session('status'))
            <div class="errorbox" style="background:#ecfdf3;color:#065f46;border-color:#a7f3d0;">
              {{ session('status') }}
            </div>
          @endif

          @if (request('expired') == '1' || session('expired') == 1)
            <div class="errorbox">Sesi login habis. Silakan login kembali.</div>
          @endif

          {{-- ✅ Lock box (muncul via JS / kalau server kirim retry_after) --}}
          <div class="errorbox lockbox" id="lockBox" style="display:none;">
            Percobaan login melebihi batas. Silakan tunggu
            <b><span id="lockTimer">04:59</span></b>
            sebelum mencoba kembali.
          </div>

          <form method="POST" action="{{ route('login.perform') }}" id="loginForm">
            @csrf

            <div class="field">
              <label class="label">Email</label>
              <input type="email" name="email" class="input"
                value="{{ old('email') }}"
                placeholder="Masukkan Email" required
                id="inpEmail">
            </div>

            <div class="field">
              <label class="label">Password</label>
              <div class="pwbox">
                <input id="password" type="password" name="password"
                  class="input input-pw" placeholder="Masukkan password" required>

                <button type="button" class="pwbtn" id="togglePw" aria-label="Tampilkan password">
                  <span class="icon-eye" id="iconEyeOpen">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"></path>
                      <circle cx="12" cy="12" r="3"></circle>
                    </svg>
                  </span>
                  <span class="icon-eye" id="iconEyeClosed" style="display:none;">
                    <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M17.94 17.94A10.94 10.94 0 0 1 12 19c-6.5 0-10-7-10-7a21.8 21.8 0 0 1 5.06-6.88"></path>
                      <path d="M9.9 4.24A10.94 10.94 0 0 1 12 5c6.5 0 10 7 10 7a21.8 21.8 0 0 1-4.2 5.94"></path>
                      <path d="M14.12 14.12A3 3 0 0 1 9.88 9.88"></path>
                      <path d="M1 1l22 22"></path>
                    </svg>
                  </span>
                </button>
              </div>
            </div>

            <div class="field">
              <label class="label">Captcha</label>

              <div style="display:flex; gap:10px; align-items:center; margin-bottom:10px;">
                <img id="captchaImg"
                     src="{{ route('captcha') }}"
                     alt="captcha"
                     style="height:50px;border-radius:10px;border:1px solid #e5e7eb;">

                <button type="button" class="pwbtn" id="reloadCaptcha"
                        aria-label="Refresh captcha" style="height:50px;">
                  ↻
                </button>
              </div>

              <input type="text" name="captcha" class="input"
                     placeholder="Ketik teks pada captcha" required id="inpCaptcha">
              {{-- ❌ sengaja tidak ada @error('captcha') di sini supaya tidak dobel --}}
            </div>

            <div class="row">
              <label class="remember">
                <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
                Ingat saya
              </label>
              <a href="{{ route('password.request') }}" class="forgot">Lupa password?</a>
            </div>

            <button class="btn-login" type="submit" id="btnLogin">Masuk</button>
          </form>
        </div>
      </div>

      <aside class="side">
        <div class="info">
          <h5>Informasi</h5>
          <p>
            Portal ini digunakan untuk mengelola data responden, penerima layanan,
            serta rekap laporan Survei Kepuasan Masyarakat.
          </p>
        </div>

        <div class="info">
          <h5>Kontak</h5>
          <p>
            Jika mengalami kendala login, silakan hubungi super admin.
          </p>
        </div>

        <div class="footer-note">
          © {{ date('Y') }} • Survei Kepuasan Masyarakat
        </div>
      </aside>
    </div>
  </section>
</main>

<script>
document.addEventListener("DOMContentLoaded", () => {
  // Toggle password
  const pw = document.getElementById('password');
  const btn = document.getElementById('togglePw');
  const eyeOpen = document.getElementById('iconEyeOpen');
  const eyeClosed = document.getElementById('iconEyeClosed');

  if (btn && pw && eyeOpen && eyeClosed) {
    btn.addEventListener('click', () => {
      const isHidden = pw.type === 'password';
      pw.type = isHidden ? 'text' : 'password';
      eyeOpen.style.display = isHidden ? 'none' : 'inline-flex';
      eyeClosed.style.display = isHidden ? 'inline-flex' : 'none';
      btn.setAttribute('aria-label', isHidden ? 'Sembunyikan password' : 'Tampilkan password');
    });
  }

  // Refresh captcha
  const capImg = document.getElementById("captchaImg");
  const capBtn = document.getElementById("reloadCaptcha");
  function refreshCaptcha(){
    if (!capImg) return;
    capImg.src = "{{ route('captcha') }}" + "?t=" + Date.now();
  }
  if (capBtn) capBtn.addEventListener("click", refreshCaptcha);
  if (capImg) {
    capImg.style.cursor = "pointer";
    capImg.addEventListener("click", refreshCaptcha);
  }

  // Lock timer
  const loginPanel = document.getElementById('loginPanel');
  const lockBox = document.getElementById('lockBox');
  const lockTimer = document.getElementById('lockTimer');

  const btnLogin = document.getElementById('btnLogin');
  const inpEmail = document.getElementById('inpEmail');
  const inpCaptcha = document.getElementById('inpCaptcha');

  function setDisabled(disabled) {
    if (btnLogin) btnLogin.disabled = disabled;
    if (inpEmail) inpEmail.disabled = disabled;
    if (pw) pw.disabled = disabled;
    if (inpCaptcha) inpCaptcha.disabled = disabled;
    if (capBtn) capBtn.disabled = disabled;
    if (btn) btn.disabled = disabled;

    if (loginPanel) loginPanel.classList.toggle('is-locked', disabled);
  }

  function formatMMSS(totalSeconds) {
    const m = Math.floor(totalSeconds / 60);
    const s = totalSeconds % 60;
    return String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
  }

  // retryAfter dari server (detik)
  let retryAfterFromServer = {{ (int) $retryAfter }};

  // kalau ada retry_after, set lockUntil agar refresh tetap konsisten
  if (retryAfterFromServer > 0) {
    const lockUntil = Date.now() + (retryAfterFromServer * 1000);
    localStorage.setItem('login_lock_until', String(lockUntil));
  }

  function startLockCountdown() {
    const raw = localStorage.getItem('login_lock_until');
    const lockUntil = raw ? parseInt(raw, 10) : 0;

    if (!lockUntil) {
      if (lockBox) lockBox.style.display = 'none';
      setDisabled(false);
      return;
    }

    const tick = () => {
      // ✅ pakai floor supaya awalnya 04:59 (bukan 05:00)
      const remaining = Math.floor((lockUntil - Date.now()) / 1000);

      if (remaining <= 0) {
        localStorage.removeItem('login_lock_until');
        if (lockBox) lockBox.style.display = 'none';
        setDisabled(false);
        return;
      }

      if (lockBox) lockBox.style.display = 'block';
      setDisabled(true);
      if (lockTimer) lockTimer.textContent = formatMMSS(remaining);

      setTimeout(tick, 1000);
    };

    tick();
  }

  startLockCountdown();
});
</script>

</body>
</html>