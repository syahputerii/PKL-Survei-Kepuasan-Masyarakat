@extends('layouts.admin-instansi')

@section('title', 'Laporan')

@section('page-title', 'Laporan')

@section('content')
<div x-data="{ openDetail: false, selectedResponse: null }" class="space-y-6">

    {{-- FORM BUAT LAPORAN --}}
    <form method="GET" action="{{ route('admin-instansi.reports.index') }}"
          class="bg-white rounded-md shadow-sm p-5 grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Tanggal Mulai</label>
            <input type="date" name="start_date" value="{{ request('start_date') }}"
                   class="w-full border-gray-300 rounded-md text-sm">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Tanggal Akhir</label>
            <input type="date" name="end_date" value="{{ request('end_date') }}"
                   class="w-full border-gray-300 rounded-md text-sm">
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Format File</label>
            <select name="format" class="w-full border-gray-300 rounded-md text-sm">
                <option value="pdf" @selected(request('format') === 'pdf')>PDF</option>
                <option value="xlsx" @selected(request('format') === 'xlsx')>Excel</option>
            </select>
        </div>
        <div class="flex items-end justify-end">
            <button type="submit" name="download" value="1"
                    class="inline-flex items-center px-4 py-2 bg-gray-800 text-white text-sm font-medium rounded-md hover:bg-gray-900">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M16 12l-4 4m0 0l-4-4m4 4V4"/>
                </svg>
                Buat Laporan
            </button>
        </div>
    </form>

    {{-- KARTU RINGKASAN --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white rounded-md shadow-sm p-5">
            <div class="text-xs font-semibold text-gray-700 mb-1">Total Responden</div>
            <div class="text-2xl font-bold text-gray-900">{{ $totalResponden ?? 0 }}</div>
            <div class="text-xs text-gray-500 mt-1">
                Periode {{ $periode ?? '-' }}
            </div>
        </div>
        <div class="bg-white rounded-md shadow-sm p-5">
            <div class="text-xs font-semibold text-gray-700 mb-1">Rata-rata Nilai IKM</div>
            <div class="text-2xl font-bold text-gray-900">{{ $rataIkm ?? '-' }}</div>
            <div class="text-xs text-gray-500 mt-1">
                Kategori: {{ $kategoriIkm ?? '-' }}
            </div>
        </div>
        <div class="bg-white rounded-md shadow-sm p-5">
            <div class="text-xs font-semibold text-gray-700 mb-1">Tingkat Respon</div>
            <div class="text-2xl font-bold text-gray-900">{{ $tingkatRespon ?? '0%' }}</div>
            <div class="text-xs text-gray-500 mt-1">
                Dari {{ $jumlahSurveiDikirim ?? 0 }} survei dikirim
            </div>
        </div>
    </div>

    {{-- GRAFIK: Kinerja per Jenis Layanan + Distribusi Tingkat Kepuasan --}}
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div class="bg-white rounded-md shadow-sm p-5">
            <div class="text-sm font-semibold text-gray-700 mb-2">
                Kinerja per Jenis Layanan
            </div>
            <div class="h-56 flex items-center justify-center border border-dashed border-gray-300 rounded-md"
                 id="chart-kinerja-layanan">
                <span class="text-xs text-gray-400">[Grafik bar per jenis layanan]</span>
            </div>
        </div>
        <div class="bg-white rounded-md shadow-sm p-5">
            <div class="text-sm font-semibold text-gray-700 mb-2">
                Distribusi Tingkat Kepuasan
            </div>
            <div class="h-56 flex items-center justify-center border border-dashed border-gray-300 rounded-md"
                 id="chart-distribusi">
                <span class="text-xs text-gray-400">[Grafik donut / pie tingkat kepuasan]</span>
            </div>
        </div>
    </div>

    {{-- DETAIL KARAKTERISTIK RESPONDEN --}}
    <div class="bg-white rounded-md shadow-sm">
        <div class="px-4 py-3 border-b border-gray-100 flex items-center justify-between">
            <div class="text-sm font-semibold text-gray-700">Detail Karakteristik Responden</div>
            <div>
                <input type="text" name="keyword" placeholder="Filter"
                       class="border-gray-300 rounded-md text-xs px-2 py-1 w-40">
            </div>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-100 text-left">
                <tr>
                    <th class="px-4 py-2 font-semibold text-gray-700">Nama</th>
                    <th class="px-4 py-2 font-semibold text-gray-700">Usia</th>
                    <th class="px-4 py-2 font-semibold text-gray-700">Jenis Kelamin</th>
                    <th class="px-4 py-2 font-semibold text-gray-700">Pekerjaan</th>
                    <th class="px-4 py-2 font-semibold text-gray-700">Pendidikan</th>
                    <th class="px-4 py-2 font-semibold text-gray-700">Alamat</th>
                    <th class="px-4 py-2 font-semibold text-gray-700">Layanan</th>
                    <th class="px-4 py-2 font-semibold text-gray-700">Aksi</th>
                </tr>
                </thead>
                <tbody>
                @forelse($responses as $response)
                    <tr class="border-t border-gray-100">
                        <td class="px-4 py-2">{{ $response->nama }}</td>
                        <td class="px-4 py-2">{{ $response->usia }}</td>
                        <td class="px-4 py-2">{{ $response->jenis_kelamin }}</td>
                        <td class="px-4 py-2">{{ $response->pekerjaan }}</td>
                        <td class="px-4 py-2">{{ $response->pendidikan }}</td>
                        <td class="px-4 py-2">{{ $response->alamat }}</td>
                        <td class="px-4 py-2">{{ $response->jenis_layanan }}</td>
                        <td class="px-4 py-2">
                            <button type="button"
                                    @click="openDetail = true; selectedResponse = {{ $response->id }}"
                                    class="inline-flex items-center text-xs text-gray-700 hover:text-gray-900">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none"
                                     viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                          d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                          d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                Lihat Jawaban
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="px-4 py-4 text-center text-sm text-gray-500">
                            Belum ada data responden.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 border-t border-gray-100 flex items-center justify-between">
            <div class="text-xs text-gray-500">
                Menampilkan {{ $responses->count() }} dari {{ $responses->total() }} data
            </div>
            <div>
                {{ $responses->links() }}
            </div>
        </div>
    </div>

    {{-- MODAL DETAIL JAWABAN RESPONDEN --}}
    <div x-cloak
         x-show="openDetail"
         class="fixed inset-0 z-40 flex items-center justify-center bg-black bg-opacity-40">
        <div @click.away="openDetail = false"
             class="bg-white w-full max-w-3xl rounded-md shadow-lg p-6 space-y-4">
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-lg font-semibold text-gray-800">Detail Jawaban Responden</h2>
                <button type="button" @click="openDetail = false"
                        class="text-gray-500 hover:text-gray-700">&times;</button>
            </div>

            {{-- tabel detail pertanyaan --}}
            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-100 text-left">
                    <tr>
                        <th class="px-4 py-2 font-semibold text-gray-700">No</th>
                        <th class="px-4 py-2 font-semibold text-gray-700">Pertanyaan</th>
                        <th class="px-4 py-2 font-semibold text-gray-700">Nilai</th>
                        <th class="px-4 py-2 font-semibold text-gray-700">Umpan Balik</th>
                    </tr>
                    </thead>
                    <tbody>
                    {{-- isi dengan loop dari jawaban responden yang dipilih --}}
                    @isset($detailJawaban)
                        @foreach($detailJawaban as $index => $item)
                            <tr class="border-t border-gray-100">
                                <td class="px-4 py-2">{{ $index + 1 }}</td>
                                <td class="px-4 py-2">{{ $item->pertanyaan }}</td>
                                <td class="px-4 py-2">{{ $item->nilai }}</td>
                                <td class="px-4 py-2">{{ $item->umpan_balik ?? '-' }}</td>
                            </tr>
                        @endforeach
                    @else
                        <tr>
                            <td colspan="4" class="px-4 py-4 text-center text-sm text-gray-500">
                                Data detail jawaban akan dimuat dari controller.
                            </td>
                        </tr>
                    @endisset
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection