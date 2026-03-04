<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | Survei Kepuasan Masyarakat</title>

  {{-- CSS SUDAH ADA – JANGAN DIUBAH --}}
  @vite('resources/css/auth.css')
</head>
<body>

<header class="topbar">
  <div class="topbar-inner">
    <div class="brand">
      {{-- GANTI "SKM" MENJADI LOGO --}}
      <img
        src="{{ asset('img/logo-dpmptsp.png') }}"
        alt="Logo DPMPTSP Kabupaten Banjar"
        style="height:34px;width:auto;margin-right:10px;vertical-align:middle;"
      >

      <span class="brand-title">Survei Kepuasan Masyarakat</span>
    </div>
    <div class="topbar-date">
      {{ now()->locale('id')->translatedFormat('l, d F Y') }}
    </div>
  </div>
</header>

<main class="wrap">
  <section class="shell">
    <div class="grid">
      <div class="panel">
        <h1 class="title">LOGIN PORTAL ADMIN</h1>
        <p class="subtitle">
          Silakan login menggunakan akun <b>Super Admin</b> atau <b>Admin Instansi</b>.
        </p>
        <div class="line"></div>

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

       @if (request('expired') == '1')
          <div class="errorbox">Sesi login habis. Silakan login kembali.</div>
        @endif

        <form method="POST" action="{{ route('login.perform') }}">
          @csrf

          <div class="field">
            <label class="label">Email</label>
            <input type="email" name="email" class="input"
              value="{{ old('email') }}"
              placeholder="Masukkan Email" required>
          </div>

          <div class="field">
            <label class="label">Password</label>
            <div class="pwbox">
              <input id="password" type="password" name="password"
                class="input input-pw" placeholder="Masukkan password" required>

              <button type="button" class="pwbtn" id="togglePw" aria-label="Tampilkan password">
                <!-- Mata terbuka -->
                <span class="icon-eye" id="iconEyeOpen">
                  <svg xmlns="http://www.w3.org/2000/svg" width="18" height="18" viewBox="0 0 24 24" fill="none"
                       stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"></path>
                    <circle cx="12" cy="12" r="3"></circle>
                  </svg>
                </span>

                <!-- Mata tertutup -->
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

          {{-- CAPTCHA (sebelum Ingat saya / Lupa password) --}}
          <div class="field">
            <label class="label">Captcha</label>

            <div style="display:flex; gap:10px; align-items:center; margin-bottom:10px;">
              <img id="captchaImg"
                   src="{{ route('captcha') }}"
                   alt="captcha"
                   style="height:50px;border-radius:10px;border:1px solid #e5e7eb;">

              {{-- tombol refresh: pakai class pwbtn biar style konsisten --}}
              <button type="button" class="pwbtn" id="reloadCaptcha" aria-label="Refresh captcha"
                      style="height:50px;">
                ↻
              </button>
            </div>

            <input type="text" name="captcha" class="input"
                   placeholder="Ketik teks pada captcha" required>

            @error('captcha')
              <div class="errorbox">{{ $message }}</div>
            @enderror
          </div>

          <div class="row">
            <label class="remember">
              <input type="checkbox" name="remember" value="1"> Ingat saya
            </label>
            <a href="{{ route('password.request') }}" class="forgot">Lupa password?</a>
          </div>

          <button class="btn-login" type="submit">Masuk</button>
        </form>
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
            Jika mengalami kendala login, silakan hubungi admin sistem instansi.
          </p>
        </div>

        <div class="footer-note">
          © {{ date('Y') }} • Survei Kepuasan Masyarakat • Sistem Internal Instansi
        </div>
      </aside>
    </div>
  </section>
</main>

<script>
document.addEventListener("DOMContentLoaded", () => {
  // Toggle show/hide password (fitur lama, tidak diubah)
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

  // Refresh captcha (baru)
  const capImg = document.getElementById("captchaImg");
  const capBtn = document.getElementById("reloadCaptcha");

  function refreshCaptcha(){
    if (!capImg) return;
    capImg.src = "{{ route('captcha') }}" + "?t=" + Date.now(); // anti-cache
  }

  if (capBtn) capBtn.addEventListener("click", refreshCaptcha);

  // opsional: klik gambar juga refresh (tidak mengubah fitur lain)
  if (capImg) {
    capImg.style.cursor = "pointer";
    capImg.addEventListener("click", refreshCaptcha);
  }
});
</script>

</body>
</html>