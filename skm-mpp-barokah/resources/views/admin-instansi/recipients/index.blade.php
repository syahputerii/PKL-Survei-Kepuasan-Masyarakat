@extends('layouts.admin-instansi')

@section('title', 'Daftar Penerima')

@section('page-title', 'Daftar Penerima')

@section('content')
<div x-data="{ openModal: false }" class="space-y-6">

    {{-- FILTER BAR --}}
    <form method="GET" action="{{ route('admin-instansi.recipients.index') }}"
          class="bg-white rounded-md shadow-sm p-5 grid grid-cols-1 md:grid-cols-4 gap-4 items-end">
        <div>
            <label class="block text-xs font-medium text-gray-700 mb-1">Status</label>
            <select name="status"
                    class="w-full border-gray-300 rounded-md text-sm">
                <option value="">Semua</option>
                <option value="sent" @selected(request('status') === 'sent')>Sudah dikirim</option>
                <option value="pending" @selected(request('status') === 'pending')>Belum diisi</option>
                <option value="completed" @selected(request('status') === 'completed')>Sudah isi</option>
            </select>
        </div>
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
        <div class="flex items-end justify-end space-x-3">
            <button type="submit"
                    class="inline-flex items-center px-4 py-2 bg-gray-800 text-white text-sm font-medium rounded-md hover:bg-gray-900">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none"
                     viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M21 21l-4.35-4.35M10.5 18a7.5 7.5 0 100-15 7.5 7.5 0 000 15z"/>
                </svg>
                Filter Data
            </button>
        </div>
    </form>

    {{-- tombol tambah --}}
    <div class="flex justify-between items-center">
        <button type="button"
                @click="openModal = true"
                class="inline-flex items-center px-4 py-2 bg-gray-700 text-white text-sm font-medium rounded-md hover:bg-gray-800">
            <span class="mr-2 text-lg leading-none">+</span>
            Tambah Penerima Baru
        </button>

        <div class="text-xs text-gray-600">
            Sudah dikirim: <span class="font-semibold">{{ $stat['sent'] ?? 0 }}</span> |
            Belum diisi: <span class="font-semibold">{{ $stat['pending'] ?? 0 }}</span> |
            Sudah isi: <span class="font-semibold">{{ $stat['completed'] ?? 0 }}</span>
        </div>
    </div>

    {{-- TABEL DAFTAR PENERIMA --}}
    <div class="bg-white rounded-md shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-100 text-left">
                <tr>
                    <th class="px-4 py-2 font-semibold text-gray-700">Nama</th>
                    <th class="px-4 py-2 font-semibold text-gray-700">No. WhatsApp</th>
                    <th class="px-4 py-2 font-semibold text-gray-700">Jenis Layanan</th>
                    <th class="px-4 py-2 font-semibold text-gray-700">Tanggal Kirim</th>
                    <th class="px-4 py-2 font-semibold text-gray-700">Status</th>
                    <th class="px-4 py-2 font-semibold text-gray-700">Tanggal Isi</th>
                </tr>
                </thead>
                <tbody>
                @forelse($recipients as $recipient)
                    <tr class="border-t border-gray-100">
                        <td class="px-4 py-2">{{ $recipient->nama }}</td>
                        <td class="px-4 py-2">{{ $recipient->no_wa }}</td>
                        <td class="px-4 py-2">{{ $recipient->jenis_layanan }}</td>
                        <td class="px-4 py-2">{{ optional($recipient->tanggal_kirim)->format('d/m/Y') }}</td>
                        <td class="px-4 py-2">
                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs
                                @class([
                                    'bg-yellow-100 text-yellow-700' => $recipient->status === 'pending',
                                    'bg-blue-100 text-blue-700' => $recipient->status === 'sent',
                                    'bg-green-100 text-green-700' => $recipient->status === 'completed',
                                ])">
                                {{ ucfirst($recipient->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-2">
                            {{ optional($recipient->tanggal_isi)->format('d/m/Y') ?? '-' }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-4 text-center text-sm text-gray-500">
                            Belum ada data penerima survei.
                        </td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- pagination kalau ada --}}
        <div class="px-4 py-3 border-t border-gray-100">
            {{ $recipients->links() }}
        </div>
    </div>

    {{-- MODAL TAMBAH PENERIMA --}}
    <div x-cloak
         x-show="openModal"
         class="fixed inset-0 z-40 flex items-center justify-center bg-black bg-opacity-40">
        <div @click.away="openModal = false"
             class="bg-white w-full max-w-2xl rounded-md shadow-lg p-6 space-y-4">
            <div class="flex items-center justify-between mb-2">
                <h2 class="text-lg font-semibold text-gray-800">Tambah Penerima Survei</h2>
                <button type="button" @click="openModal = false"
                        class="text-gray-500 hover:text-gray-700">&times;</button>
            </div>

            <form method="POST" action="{{ route('admin-instansi.recipients.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Nama</label>
                    <input type="text" name="nama" class="w-full border-gray-300 rounded-md text-sm"
                           value="{{ old('nama') }}">
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Nomor WhatsApp *</label>
                    <input type="text" name="no_wa" class="w-full border-gray-300 rounded-md text-sm"
                           placeholder="08xxxxxxxxxx" value="{{ old('no_wa') }}" required>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Jenis Layanan *</label>
                    <select name="jenis_layanan" class="w-full border-gray-300 rounded-md text-sm" required>
                        <option value="">Pilih jenis layanan</option>
                        @foreach($jenisLayanan as $layanan)
                            <option value="{{ $layanan->id }}">{{ $layanan->nama }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Preview Pesan WhatsApp</label>
                    <textarea readonly rows="3"
                              class="w-full border-gray-300 rounded-md text-sm bg-gray-100">
"Halo! Kami mengundang Anda untuk mengisi survei kepuasan layanan yang baru saja Anda terima.
Klik link berikut: {{ url('/survey/{kode}') }}
Terima kasih!"
                    </textarea>
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Informasi Penting</label>
                    <textarea name="informasi_penting" rows="3"
                              class="w-full border-gray-300 rounded-md text-sm"
                              placeholder="Contoh: Survei ini bersifat rahasia dan tidak mempengaruhi layanan Anda.">{{ old('informasi_penting') }}</textarea>
                </div>

                <div class="flex justify-end pt-2">
                    <button type="submit"
                            class="inline-flex items-center px-4 py-2 bg-gray-800 text-white text-sm font-medium rounded-md hover:bg-gray-900">
                        {{-- icon "simpan & kirim" --}}
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none"
                             viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M5 12h14M12 5l7 7-7 7"/>
                        </svg>
                        Simpan &amp; Kirim
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection