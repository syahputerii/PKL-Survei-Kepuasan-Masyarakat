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
    public function summary(Request $request)
    {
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

    public function export(Request $request)
    {
        $request->validate([
            'format' => ['required', 'in:pdf,xls,xlsx'],
        ]);

        $format = $request->query('format');

        // DATA DUMMY (nanti ganti query DB)
        $items = [
            ['nama' => 'Budi', 'nilai' => 88, 'tanggal' => now()->toDateString()],
            ['nama' => 'Siti', 'nilai' => 92, 'tanggal' => now()->toDateString()],
        ];

        $data = [
            'judul'   => 'Laporan Survei Kepuasan Masyarakat',
            'periode' => 'Semua Periode',
            'items'   => $items,
        ];

        $filename = 'laporan_' . now()->format('Ymd_His');

        // ===== PDF =====
        if ($format === 'pdf') {
            return Pdf::loadView(
                'admin-instansi.laporan',
                $data
            )->download($filename . '.pdf');
        }

        // ===== EXCEL =====
        return Excel::download(
            new LaporanExport($items),
            $filename . '.' . $format
        );
    }
}