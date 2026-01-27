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
      <span class="brand-badge">SKM</span>
      <span class="brand-title">Survei Kepuasan Masyarakat</span>
    </div>
    <div class="topbar-date">
      {{ now()->translatedFormat('l, d F Y') }}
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

        <form method="POST" action="{{ route('login.perform') }}">
          @csrf

          <div class="field">
            <label class="label">Email</label>
            <input type="email" name="email" class="input"
              value="{{ old('email') }}"
              placeholder="contoh@instansi.go.id" required>
          </div>

          <div class="field">
            <label class="label">Password</label>
            <div class="pwbox">
              <input id="password" type="password" name="password"
                class="input input-pw" placeholder="Masukkan password" required>
              <button type="button" class="pwbtn" id="togglePw">👁</button>
            </div>
          </div>

          <div class="row">
            <label class="remember">
              <input type="checkbox"> Ingat saya
            </label>
            <a href="#" class="forgot">Lupa password?</a>
          </div>

          <button class="btn-login" type="submit">Masuk</button>

          <div class="dummy">
            <b>Akun dummy:</b><br>
            Admin Instansi: instansi@skm.go.id / admin123<br>
            Super Admin: superadmin@skm.go.id / admin123
          </div>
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
  const pw = document.getElementById('password');
  const btn = document.getElementById('togglePw');
  btn.onclick = () => {
    pw.type = pw.type === 'password' ? 'text' : 'password';
    btn.textContent = pw.type === 'password' ? '👁' : '🙈';
  };
</script>

</body>
</html>
