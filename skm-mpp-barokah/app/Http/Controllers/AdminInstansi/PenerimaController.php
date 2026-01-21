<?php

namespace App\Http\Controllers\AdminInstansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PenerimaController extends Controller
{
    public function index(Request $request)
    {
        // Dummy data dulu supaya FE jalan
        $services = [
            'Pelayanan', 'Perizinan', 'Administrasi', 'Pengaduan'
        ];

        $recipients = []; // nanti diganti query DB

        $summary = [
            'sent' => 0,
            'not_filled' => 0,
            'filled' => 0,
        ];

        $exampleSurveyUrl = url('/survei?token=contoh-token');

        return view('admin-instansi.penerima', compact(
            'services',
            'recipients',
            'summary',
            'exampleSurveyUrl'
        ));
    }

    public function store(Request $request)
    {
        // sementara validasi dasar
        $validated = $request->validate([
            'name' => ['required','string','max:255'],
            'wa' => ['required','string','max:30'],
            'service' => ['required','string','max:255'],
            'survey_url' => ['nullable','string'],
        ]);

        // TODO: simpan ke DB + kirim WA gateway

        return redirect()
            ->route('admin-instansi.penerima')
            ->with('success', 'Penerima berhasil ditambahkan (dummy).');
    }
}