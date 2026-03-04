<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Reset Password | Survei Kepuasan Masyarakat</title>

  {{-- CSS SUDAH ADA – JANGAN DIUBAH --}}
  @vite('resources/css/auth.css')
</head>
<body>

<header class="topbar">
  <div class="topbar-inner">
    <div class="brand">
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
        <h1 class="title">RESET PASSWORD</h1>
        <p class="subtitle">
          Masukkan password baru untuk akun admin kamu.
        </p>
        <div class="line"></div>

        @if ($errors->any())
          <div class="errorbox">
            {{ $errors->first() }}
          </div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
          @csrf

          <input type="hidden" name="token" value="{{ $token }}">

          <div class="field">
            <label class="label">Email</label>
            <input type="email" name="email" class="input"
              value="{{ old('email', $email) }}"
              placeholder="Masukkan Email" required>
          </div>

          <div class="field">
            <label class="label">Password Baru</label>
            <input type="password" name="password" class="input"
              placeholder="Minimal 6 karakter" required>
          </div>

          <div class="field">
            <label class="label">Konfirmasi Password Baru</label>
            <input type="password" name="password_confirmation" class="input"
              placeholder="Ulangi password baru" required>
          </div>

          <button class="btn-login" type="submit">Simpan Password</button>

          <div class="row" style="margin-top:12px;">
            <a href="{{ route('login') }}" class="forgot">Kembali ke Login</a>
          </div>
        </form>
      </div>

      <aside class="side">
        <div class="info">
          <h5>Catatan</h5>
          <p>
            Jika link reset sudah kedaluwarsa, ulangi proses “Lupa Password” dari halaman login.
          </p>
        </div>

        <div class="footer-note">
          © {{ date('Y') }} • Survei Kepuasan Masyarakat • Sistem Internal Instansi
        </div>
      </aside>
    </div>
  </section>
</main>

</body>
</html>