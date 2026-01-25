<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | Survei Kepuasan Masyarakat</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  @vite(['resources/css/auth.css'])
</head>

<body>

<nav class="navbar navbar-expand-lg topbar">
  <div class="container d-flex justify-content-between align-items-center">
    <a class="navbar-brand d-flex align-items-center gap-2" href="/">
      <span class="brand-badge">SKM</span>
      <span>Survei Kepuasan Masyarakat</span>
    </a>

    <div class="topbar-date">
      {{ now()->translatedFormat('l, d F Y') }}
    </div>
  </div>
</nav>

<div class="wrap">
  <div class="shell">
    <div class="grid">

      {{-- LEFT / FORM --}}
      <div class="panel">
        <h1 class="title">Login Portal Admin</h1>
        <p class="subtitle">
          Silakan login menggunakan akun <b>Super Admin</b> atau <b>Admin Instansi</b>.
        </p>
        <div class="line"></div>

        @if ($errors->any())
          <div class="errorbox">
            <ul class="m-0 ps-3">
              @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        @if (session('error'))
          <div class="errorbox">
            {{ session('error') }}
          </div>
        @endif

        <form method="POST" action="{{ route('login.perform') }}">
          @csrf

          {{-- ✅ ROLE dropdown hilang, tapi tetap dikirim (ganti ke super_admin kalau mau tes super admin) --}}
          <input type="hidden" name="role" value="admin_instansi">

          <div class="mb-3">
            <label class="form-label">Email</label>
            <input
              type="email"
              name="email"
              class="form-control"
              value="{{ old('email', 'instansi@skm.go.id') }}"
              placeholder="contoh@instansi.go.id"
              required
            >
          </div>

          <div class="mb-3">
            <label class="form-label">Password</label>
            <div class="input-group">
              <input
                id="password"
                type="password"
                name="password"
                class="form-control"
                placeholder="Masukkan password"
                required
              >
              <button type="button" class="btn btn-eye" id="togglePw" aria-label="Lihat password">👁</button>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center mb-3">
            <label class="d-flex align-items-center gap-2 m-0" style="font-size:13px;color:#374151;font-weight:700;">
              <input type="checkbox" name="remember" value="1" {{ old('remember') ? 'checked' : '' }}>
              Ingat saya
            </label>

            <a href="#" class="text-decoration-none" style="font-size:13px;font-weight:700;color:#1d4ed8;"
               onclick="alert('Silakan hubungi Super Admin untuk reset password.'); return false;">
              Lupa password?
            </a>
          </div>

          <button class="btn-login" type="submit">Masuk</button>

          <div class="text-muted mt-3" style="font-size:12.5px;">
            Pastikan data yang Anda input benar. Aktivitas login tercatat untuk keamanan sistem.
          </div>

          <div class="text-muted mt-2" style="font-size:12.5px;">
            <b>Akun dummy:</b> <br>
            Admin Instansi: instansi@skm.go.id / admin123 <br>
            Super Admin: superadmin@skm.go.id / admin123
          </div>
        </form>
      </div>

      {{-- RIGHT / INFO --}}
      <div class="side">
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
      </div>

    </div>
  </div>
</div>

<script>
  const pw = document.getElementById('password');
  const btn = document.getElementById('togglePw');

  if (pw && btn) {
    btn.addEventListener('click', () => {
      const show = pw.type === 'password';
      pw.type = show ? 'text' : 'password';
      btn.textContent = show ? '🙈' : '👁';
      btn.setAttribute('aria-label', show ? 'Sembunyikan password' : 'Lihat password');
    });
  }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
