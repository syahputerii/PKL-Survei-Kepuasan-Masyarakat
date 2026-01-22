<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login | Survei Kepuasan Masyarakat</title>


  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <link rel="stylesheet" href="/css/auth-login.css?v=1">
</head>

<body>

<!-- NAVBAR (LOGO SAJA) -->
<nav class="navbar navbar-expand-lg topbar">
  <div class="container">
    <a class="navbar-brand d-flex align-items-center gap-2" href="/">
      <span class="brand-badge">SKM</span>
      <span>Survei Kepuasan Masyarakat</span>
    </a>
  </div>
</nav>

<!-- LOGIN CONTENT -->
<div class="wrap">
  <div class="shell">
    <div class="grid">

      <!-- LEFT / FORM -->
      <div class="panel">
        <h1 class="title">Login Portal Admin</h1>
        <p class="subtitle">
          Selamat Datang di Portal Admin Survei Kepuasan Masyarakat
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

        <form method="POST" action="/login">
          @csrf

          {{-- ROLE DIHILANGKAN --}}
          {{-- Jika backend butuh role, bisa pakai hidden input --}}
          {{-- <input type="hidden" name="role" value="admin_instansi"> --}}

          <div class="mb-3">
            <label class="form-label">Email</label>
            <input
              type="email"
              name="email"
              class="form-control"
              value="{{ old('email') }}"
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
              <button type="button" class="btn btn-outline-secondary" id="togglePw">
                Lihat
              </button>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center mb-3">
            <label class="d-flex align-items-center gap-2 m-0"
                   style="font-size:13px;color:#374151;font-weight:700;">
              <input type="checkbox" name="remember" value="1">
              Ingat saya
            </label>

            <a href="#"
               class="text-decoration-none"
               style="font-size:13px;font-weight:700;color:#1d4ed8;"
               onclick="alert('Silakan hubungi Super Admin untuk reset password.'); return false;">
              Lupa password?
            </a>
          </div>

          <button class="btn-login" type="submit">Masuk</button>

          <div class="text-muted mt-3" style="font-size:12.5px;">
            Pastikan data yang Anda input benar. Aktivitas login tercatat untuk keamanan sistem.
          </div>
        </form>
      </div>

      <!-- RIGHT / INFO -->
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

<!-- SCRIPT -->
<script>
  const pw = document.getElementById('password');
  const btn = document.getElementById('togglePw');

  if (pw && btn) {
    btn.addEventListener('click', () => {
      const isPw = pw.type === 'password';
      pw.type = isPw ? 'text' : 'password';
      btn.textContent = isPw ? 'Sembunyi' : 'Lihat';
    });
  }
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
