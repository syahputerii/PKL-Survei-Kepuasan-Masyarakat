<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin Instansi')</title>

    {{-- Bootstrap Icons --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Page styles --}}
    @stack('styles')
</head>
<body>

<div class="sa-wrapper d-flex">

    {{-- Backdrop untuk mobile (WAJIB ada data-sidebar-overlay) --}}
    <div class="sa-backdrop d-lg-none" data-sidebar-overlay></div>

    {{-- Sidebar --}}
    @include('partials.admin-instansi.sidebar')

    {{-- Main --}}
    <div class="sa-main flex-grow-1 d-flex flex-column min-vh-100">
        @include('partials.admin-instansi.topbar')

        <main class="py-4">
            <div class="container-fluid">
                @yield('content')
            </div>
        </main>
    </div>
</div>

{{-- =========================
   GLOBAL MODALS (opsional tapi disarankan)
   - Modal Profil Admin Instansi (klik pojok kanan)
   ========================= --}}
@includeIf('partials.admin-instansi.modal-profil')

{{-- Modal stack (jika halaman lain butuh modal tambahan) --}}
@stack('modals')

{{-- Page scripts stack --}}
@stack('scripts')

{{-- Helper kecil untuk ambil CSRF di JS (opsional) --}}
<script>
  window.__CSRF__ = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
</script>

{{-- =========================
   AUTO LOGOUT JIKA IDLE (120 menit) — BENAR-BENAR LOGOUT
   - Jika tidak ada aktivitas user selama 120 menit:
     1) POST /logout (mengakhiri session)
     2) Redirect ke /login?expired=1 (agar login menampilkan pesan)
   ========================= --}}
<script>
(function () {
  const IDLE_MINUTES = 120;
  const IDLE_MS = IDLE_MINUTES * 60 * 1000;

  let timer;

  function doLogoutExpired() {
    fetch("{{ route('logout.admin_instansi') }}", {
      method: "POST",
      headers: {
        "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
        "Accept": "application/json"
      },
      credentials: "same-origin"
    }).finally(() => {
      window.location.href = "{{ route('login') }}?expired=1";
    });
  }

  function reset() {
    clearTimeout(timer);
    timer = setTimeout(doLogoutExpired, IDLE_MS);
  }

  ["mousemove","mousedown","click","scroll","keypress","touchstart"].forEach(evt => {
    window.addEventListener(evt, reset, { passive: true });
  });

  reset();
})();
</script>

</body>
</html>