<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'SKM Portal')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- Bootstrap CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- CSS & JS Laravel via Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg public-navbar sticky-top">
    <div class="container py-2">
        <div class="navbar-brand p-0 m-0">
            <div class="brand-title">SKM Portal</div>
            <small class="brand-subtitle">Survei Kepuasan Masyarakat</small>
        </div>

        <div class="ms-auto navbar-text">
            {{-- contoh tanggal, boleh sesuaikan --}}
            Senin, 05 September 2025
        </div>
    </div>
</nav>

<main class="py-4">
    <div class="container">
        @yield('content')
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

{{-- tempat script tambahan per-halaman (misalnya validasi data responden) --}}
@yield('scripts')

</body>
</html>