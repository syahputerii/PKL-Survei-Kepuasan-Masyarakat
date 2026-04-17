<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Lupa Password | Survei Kepuasan Masyarakat</title>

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
        <h1 class="title">LUPA PASSWORD</h1>
        <p class="subtitle">
          Masukkan email dan username akun admin. Silakan cek email yang diinputkan.
        </p>
        <div class="line"></div>

        @if (session('status'))
          <div class="errorbox" style="background:#ecfdf3;color:#065f46;border-color:#a7f3d0;">
            {{ session('status') }}
          </div>
        @endif

        @if ($errors->any())
          <div class="errorbox">
            {{ $errors->first() }}
          </div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
          @csrf

          <div class="field">
            <label class="label">Email</label>
            <input type="email" name="email" class="input"
              value="{{ old('email') }}"
              placeholder="Masukkan Email" required>
          </div>

          <div class="field" style="margin-top:12px;">
            <label class="label">Username</label>
            <input type="text" name="username" class="input"
              value="{{ old('username') }}"
              placeholder="Masukkan Username" required>
          </div>

          <button class="btn-login" id="submitBtn" type="submit">
            Kirim Link Reset
          </button>

          <div class="row" style="margin-top:12px;">
            <a href="{{ route('login') }}" class="forgot">Kembali ke Login</a>
          </div>
        </form>
      </div>

      <aside class="side">
        <div class="info">
          <h5>Informasi</h5>
          <p>
            Link reset hanya berlaku beberapa menit. Jika tidak masuk inbox, cek folder spam.
            Permintaan reset dibatasi untuk mencegah pengiriman berulang dalam waktu singkat.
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
  const form = document.querySelector('form');
  const submitBtn = document.getElementById('submitBtn');

  form.addEventListener('submit', function () {
    if (form.checkValidity()) {
      submitBtn.disabled = true;
      submitBtn.innerText = 'Mengirim...';
    }
  });
</script>

</body>
</html>