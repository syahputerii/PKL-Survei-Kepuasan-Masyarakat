<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>@yield('title', 'SKM Portal')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    {{-- CSRF TOKEN untuk fetch POST --}}
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Bootstrap CDN --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    {{-- CSS & JS Laravel via Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg public-navbar sticky-top">
    <div class="container py-2">
        <div class="navbar-brand p-0 m-0">
            <small class="brand-subtitle">Survei Kepuasan Masyarakat</small>
        </div>

        <div class="ms-auto navbar-text">
            {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
        </div>
    </div>
</nav>

<main class="py-4">
    <div class="container">
        @yield('content')
    </div>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

{{-- =========================================
   GLOBAL HELPER UNTUK DRAFT SURVEI
   Dipakai oleh:
   - data-responden.blade.php
   - pilih-instansi.blade.php
   - survei.blade.php
   - kritik-saran.blade.php
========================================= --}}
<script>
    const DRAFT_TOKEN_KEY = 'draft_survei_token';

    function getDraftToken() {
        let token = localStorage.getItem(DRAFT_TOKEN_KEY);

        if (!token) {
            token = crypto.randomUUID();
            localStorage.setItem(DRAFT_TOKEN_KEY, token);
        }

        return token;
    }

    async function loadDraft() {
        const token = getDraftToken();

        const response = await fetch(`/draft-survei/load?draft_token=${encodeURIComponent(token)}`, {
            method: 'GET',
            credentials: 'same-origin',
            headers: {
                'Accept': 'application/json'
            }
        });

        return await response.json();
    }

    async function saveDraft(payload = {}) {
        const token = getDraftToken();
        const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        const response = await fetch('/draft-survei/save', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                draft_token: token,
                ...payload
            })
        });

        return await response.json();
    }

    async function submitDraft() {
        const token = getDraftToken();
        const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        const response = await fetch('/draft-survei/submit', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                draft_token: token
            })
        });

        return await response.json();
    }

    async function resetDraft() {
        const token = getDraftToken();
        const csrf = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

        const response = await fetch('/draft-survei/reset', {
            method: 'POST',
            credentials: 'same-origin',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
                'Accept': 'application/json'
            },
            body: JSON.stringify({
                draft_token: token
            })
        });

        return await response.json();
    }

    function clearDraftToken() {
        localStorage.removeItem(DRAFT_TOKEN_KEY);
    }

    function debounce(func, delay = 500) {
        let timer;
        return function (...args) {
            clearTimeout(timer);
            timer = setTimeout(() => func.apply(this, args), delay);
        };
    }
</script>

{{-- tempat script tambahan per-halaman --}}
@yield('scripts')

</body>
</html>