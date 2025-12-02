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

<nav class="navbar navbar-expand-lg navbar-light bg-white shadow-sm">
    <div class="container py-2">
        <div>
            <div class="fw-bold">SKM Portal</div>
            <small class="text-muted">Survei Kepuasan Masyarakat</small>
        </div>
        <div class="ms-auto text-end small text-muted">
            {{-- contoh tanggal statis, nanti bisa diganti pakai helper Laravel --}}
            Senin, 05 September 2025
            {{-- atau: {{ now()->translatedFormat('l, d F Y') }} --}}
        </div>
    </div>
</nav>

<main class="py-4">
    <div class="container">
        @yield('content')
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>