<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class LaporanControllerSA extends Controller
{
    public function export(Request $request)
    {
        $format  = strtolower($request->query('format', 'pdf'));
        $periode = strtolower($request->query('periode', 'bulanan'));

        if (!in_array($format, ['pdf', 'xlsx', 'csv'], true)) {
            return response()->json([
                'message' => 'Format tidak valid. Gunakan: pdf, xlsx, csv'
            ], 422);
        }

        $items = []; // TODO: ambil data dari DB

        $filename = 'laporan_super_admin_' . $periode . '_' . now()->format('Ymd_His');

        if ($format === 'pdf') {
            return Pdf::loadView('super-admin.laporan-pdf', [
                'items' => $items,
                'periode' => $periode,
                'generated_at' => now(),
            ])->setPaper('a4', 'portrait')
              ->download($filename . '.pdf');
        }

        $rows = [];
        $rows[] = ['No', 'Nama Instansi', 'Nilai IKM', 'Total Survei', 'Responden'];

        foreach ($items as $i => $it) {
            $rows[] = [
                $i + 1,
                $it['nama_instansi'] ?? '-',
                $it['nilai_ikm'] ?? 0,
                $it['total_survei'] ?? 0,
                $it['responden'] ?? 0,
            ];
        }

        return Excel::download(new class($rows) implements \Maatwebsite\Excel\Concerns\FromArray {
            public function __construct(private array $rows) {}
            public function array(): array { return $this->rows; }
        }, $filename . '.' . $format);
    }
}