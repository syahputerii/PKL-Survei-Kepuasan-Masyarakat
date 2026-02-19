<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Verifikasi Email')</title>

    {{-- Sesuaikan dengan asset CSS kamu --}}
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/admin-instansi.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @stack('styles')

    <style>
        body { background: #f6f7fb; }
        .auth-wrap { min-height: 100vh; display:flex; align-items:center; justify-content:center; padding: 24px; }
        .auth-card { max-width: 760px; width: 100%; border-radius: 18px; border: 0; }
    </style>
</head>
<body>

<div class="auth-wrap">
    <div class="card shadow-sm auth-card">
        <div class="card-body p-4 p-lg-5">
            @yield('content')
        </div>
    </div>
</div>

{{-- Sesuaikan dengan asset JS kamu --}}
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
@stack('scripts')
</body>
</html>