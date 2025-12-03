<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') - SKM Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    {{-- pakai Tailwind CDN biar cepat, sesuaikan kalau kamu sudah punya asset sendiri --}}
    <script src="https://cdn.tailwindcss.com"></script>
    {{-- optional: alpine buat modal --}}
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 font-sans antialiased">
<div class="min-h-screen flex">

    {{-- SIDEBAR --}}
    <aside class="w-64 bg-gray-200 border-r border-gray-300 flex flex-col">
        <div class="px-6 py-5 border-b border-gray-300">
            <div class="text-sm text-gray-500 leading-tight">Survei Kepuasan Masyarakat</div>
            <div class="text-xl font-semibold text-gray-800">SKM Admin</div>
        </div>

        <nav class="flex-1 py-4 space-y-1">
            <a href="{{ route('admin-instansi.dashboard') }}"
               class="block px-6 py-3 text-sm font-medium
                    {{ request()->routeIs('admin-instansi.dashboard') ? 'bg-gray-300 text-gray-900' : 'text-gray-700 hover:bg-gray-300' }}">
                Dashboard
            </a>
            <a href="{{ route('admin-instansi.recipients.index') }}"
               class="block px-6 py-3 text-sm font-medium
                    {{ request()->routeIs('admin-instansi.recipients.*') ? 'bg-gray-300 text-gray-900' : 'text-gray-700 hover:bg-gray-300' }}">
                Daftar Penerima
            </a>
            <a href="{{ route('admin-instansi.reports.index') }}"
               class="block px-6 py-3 text-sm font-medium
                    {{ request()->routeIs('admin-instansi.reports.*') ? 'bg-gray-300 text-gray-900' : 'text-gray-700 hover:bg-gray-300' }}">
                Laporan
            </a>
            {{-- kalau nanti ada menu Kritik & Saran tinggal tambahkan di sini --}}
        </nav>
    </aside>

    {{-- MAIN AREA --}}
    <div class="flex-1 flex flex-col">

        {{-- TOPBAR --}}
        <header class="h-16 border-b border-gray-300 bg-white flex items-center justify-between px-8">
            <div class="text-lg font-semibold text-gray-800">
                @yield('page-title')
            </div>
            <div class="flex items-center space-x-6 text-sm text-gray-600">
                <span>{{ now()->translatedFormat('l, d F Y') }}</span>
                <div class="flex items-center space-x-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none"
                         viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M5.121 17.804A7 7 0 1118.88 7.196 7 7 0 015.12 17.804z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M15 19.5A3.5 3.5 0 0011.5 16h-1A3.5 3.5 0 007 19.5"/>
                    </svg>
                    <span>Admin Instansi</span>
                </div>
            </div>
        </header>

        {{-- CONTENT --}}
        <main class="flex-1 p-8">
            @yield('content')
        </main>
    </div>
</div>
</body>
</html>