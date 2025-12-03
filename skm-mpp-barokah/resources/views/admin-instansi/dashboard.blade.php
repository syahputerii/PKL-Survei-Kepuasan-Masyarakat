@extends('layouts.admin-instansi')

@section('title', 'Dashboard')

@section('page-title', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
        {{-- Total Survei Dikirim --}}
        <div class="bg-white rounded-md shadow-sm p-5">
            <div class="text-sm font-semibold text-gray-700 mb-2">
                Total Survei Dikirim
            </div>
            <div class="text-3xl font-bold text-gray-900">
                {{ $totalSurvei ?? 0 }}
            </div>
        </div>

        {{-- Rata-rata IKM --}}
        <div class="bg-white rounded-md shadow-sm p-5">
            <div class="text-sm font-semibold text-gray-700 mb-2">
                Rata-rata IKM
            </div>
            <div class="text-3xl font-bold text-gray-900">
                {{ $rataIkm ?? '-' }}
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        {{-- Pemberitahuan --}}
        <div class="bg-white rounded-md shadow-sm p-5 flex flex-col">
            <div class="flex items-center justify-between mb-2">
                <div class="text-sm font-semibold text-gray-700">
                    Pemberitahuan
                </div>
                <span class="text-xs text-gray-400" title="Informasi singkat tentang kinerja instansi">
                    i
                </span>
            </div>
            <div class="flex-1 text-sm text-gray-700 leading-relaxed">
                {{ $pesanKinerja ?? 'Belum ada pemberitahuan kinerja instansi.' }}
            </div>
        </div>

        {{-- Kinerja instansi per bulan --}}
        <div class="bg-white rounded-md shadow-sm p-5">
            <div class="flex items-center justify-between mb-2">
                <div class="text-sm font-semibold text-gray-700">
                    Kinerja instansi per bulan
                </div>
                <div class="text-xs text-gray-500">
                    5 bulan terakhir
                </div>
            </div>
            {{-- placeholder chart, isi dengan Chart.js / Library lain --}}
            <div class="h-56 flex items-center justify-center border border-dashed border-gray-300 rounded-md"
                 id="chart-kinerja">
                <span class="text-xs text-gray-400">[Grafik kinerja akan ditampilkan di sini]</span>
            </div>
        </div>
    </div>
@endsection