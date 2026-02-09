<?php

namespace App\Http\Controllers\Api\AdminInstansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

// PDF
use Barryvdh\DomPDF\Facade\Pdf;

// EXCEL
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\LaporanExport;

class LaporanController extends Controller
{
    /**
     * SUMMARY LAPORAN (LAMA)
     * GET /api/admin-instansi/laporan/summary?start_date=YYYY-MM-DD&end_date=YYYY-MM-DD
     */
    public function summary(Request $request)
    {
        // Nanti akan diganti query DB real
        $start = $request->query('start_date');
        $end   = $request->query('end_date');

        return response()->json([
            'total_respondents' => 0,
            'avg_ikm' => 0,
            'period' => ($start && $end) ? "$start s/d $end" : 'Semua periode',
            'category' => 'Belum ada data',
            'response_rate' => 0,
            'sent_count' => 0,
        ]);
    }

    /**
     * EXPORT LAPORAN (BARU)
     * GET /api/admin-instansi/laporan/export?format=pdf|xls|xlsx&start_date=YYYY-MM-DD&end_date=YYYY-MM-DD
     */
    public function export(Request $request)
    {
        $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date'   => ['nullable', 'date', 'after_or_equal:start_date'],
            'format'     => ['required', 'in:pdf,xls,xlsx'],
        ]);

        $format = $request->query('format');
        $start  = $request->query('start_date');
        $end    = $request->query('end_date');

        // ============================
        // DATA DUMMY (GANTI QUERY DB)
        // ============================
        $items = [
            // contoh (hapus jika tidak perlu)
            // ['nama' => 'Budi', 'nilai' => 88, 'tanggal' => '2026-02-08'],
        ];

        $data = [
            'judul'   => 'Laporan Survei Kepuasan Masyarakat',
            'periode' => ($start && $end) ? "$start s/d $end" : 'Semua periode',
            'instansi'=> 'Admin Instansi',
            'items'   => $items,
        ];

        $filename = 'laporan_' . now()->format('Ymd_His');

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('laporan.pdf', $data)->setPaper('a4', 'portrait');
            return $pdf->download($filename . '.pdf');
        }

        // xls / xlsx
        return Excel::download(
            new LaporanExport($items),
            $filename . '.' . $format
        );
    }
}