<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Exports\LaporanSuperAdminExport;
use App\Services\IkmService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Concerns\FromArray;

class LaporanControllerSA extends Controller
{
    protected function nowLocal(): Carbon
    {
        return Carbon::now(config('app.timezone', 'Asia/Jakarta'));
    }

    protected function getDateRange(Request $request): array
    {
        $request->validate([
            'start_date' => ['nullable', 'date'],
            'end_date'   => ['nullable', 'date'],
            'periode'    => ['nullable', 'string'],
        ]);

        $startDate = $request->query('start_date');
        $endDate   = $request->query('end_date');
        $periode   = strtolower($request->query('periode', 'bulanan'));

        if ($startDate !== null || $endDate !== null) {
            $messages = [];

            if (!$startDate) {
                $messages['start_date'] = 'Tanggal awal wajib diisi.';
            }

            if (!$endDate) {
                $messages['end_date'] = 'Tanggal akhir wajib diisi.';
            }

            if (!empty($messages)) {
                throw ValidationException::withMessages($messages);
            }

            if (Carbon::parse($startDate)->gt(Carbon::parse($endDate))) {
                throw ValidationException::withMessages([
                    'end_date' => 'Tanggal akhir harus sama atau setelah tanggal awal.',
                ]);
            }

            return [$startDate, $endDate, 'manual'];
        }

        $now = $this->nowLocal()->copy();

        switch ($periode) {
            case 'harian':
                $startDate = $now->copy()->toDateString();
                $endDate   = $now->copy()->toDateString();
                break;

            case 'mingguan':
                $startDate = $now->copy()->startOfWeek()->toDateString();
                $endDate   = $now->copy()->endOfWeek()->toDateString();
                break;

            case 'triwulan':
                $startDate = $now->copy()->startOfQuarter()->toDateString();
                $endDate   = $now->copy()->endOfQuarter()->toDateString();
                break;

            case 'tahunan':
                $startDate = $now->copy()->startOfYear()->toDateString();
                $endDate   = $now->copy()->endOfYear()->toDateString();
                break;

            case 'semua':
                $startDate = null;
                $endDate   = null;
                break;

            case 'bulanan':
            default:
                $startDate = $now->copy()->startOfMonth()->toDateString();
                $endDate   = $now->copy()->endOfMonth()->toDateString();
                $periode   = 'bulanan';
                break;
        }

        return [$startDate, $endDate, $periode];
    }

    protected function applyDateFilter($query, string $column, ?string $start, ?string $end)
    {
        if ($start && $end) {
            $query->whereBetween($column, [
                $start . ' 00:00:00',
                $end . ' 23:59:59',
            ]);
        } elseif ($start) {
            $query->where($column, '>=', $start . ' 00:00:00');
        } elseif ($end) {
            $query->where($column, '<=', $end . ' 23:59:59');
        }

        return $query;
    }

    protected function getIkmCategory(float $avgIkm): string
    {
        if ($avgIkm >= 88.31) {
            return 'Sangat Baik';
        }

        if ($avgIkm >= 76.61) {
            return 'Baik';
        }

        if ($avgIkm >= 65.00) {
            return 'Kurang Baik';
        }

        if ($avgIkm > 0) {
            return 'Tidak Baik';
        }

        return 'Belum ada data';
    }

    protected function getPeriodLabel(?string $start, ?string $end, string $periode = 'bulanan'): string
    {
        if ($start && $end) {
            return $start . ' s/d ' . $end;
        }

        if ($start) {
            return 'Mulai ' . $start;
        }

        if ($end) {
            return 'Sampai ' . $end;
        }

        return 'Semua periode (' . ucfirst($periode) . ')';
    }

    protected function getInstansiRows(?string $start, ?string $end): array
    {
        $query = DB::table('instansi')
            ->leftJoin('survei', function ($join) {
                $join->on('survei.id_instansi', '=', 'instansi.id_instansi')
                    ->where('survei.status_submit', 1);
            })
            ->leftJoin('jawaban', 'jawaban.id_survei', '=', 'survei.id_survei');

        $this->applyDateFilter($query, 'survei.created_at', $start, $end);

        $rows = $query
            ->selectRaw('
                instansi.id_instansi,
                instansi.nama_instansi,
                COUNT(DISTINCT survei.id_survei) as total_survei,
                COUNT(DISTINCT survei.id_responden) as responden,
                ROUND(COALESCE(AVG(jawaban.nilai_bintang), 0) * 20, 2) as nilai_ikm,
                MAX(survei.created_at) as terakhir_survei
            ')
            ->groupBy('instansi.id_instansi', 'instansi.nama_instansi')
            ->orderByDesc('nilai_ikm')
            ->orderBy('instansi.nama_instansi')
            ->get();

        return $rows->map(function ($row) {
            $nilaiIkm = (float) ($row->nilai_ikm ?? 0);

            return [
                'id_instansi'     => $row->id_instansi,
                'nama_instansi'   => $row->nama_instansi ?? '-',
                'nilai_ikm'       => number_format($nilaiIkm, 2, '.', ''),
                'total_survei'    => (int) ($row->total_survei ?? 0),
                'responden'       => (int) ($row->responden ?? 0),
                'status'          => ((int) ($row->total_survei ?? 0) > 0) ? 'Aktif' : 'Belum Ada Survei',
                'kategori'        => $this->getIkmCategory($nilaiIkm),
                'terakhir_survei' => $row->terakhir_survei
                    ? Carbon::parse($row->terakhir_survei)
                        ->timezone(config('app.timezone', 'Asia/Jakarta'))
                        ->format('Y-m-d H:i:s')
                    : '-',
            ];
        })->toArray();
    }

    protected function getSummaryData(array $items, string $periodLabel, ?string $start, ?string $end): array
    {
        $totalInstansi  = count($items);
        $instansiAktif  = collect($items)->where('total_survei', '>', 0)->count();
        $totalSurvei    = collect($items)->sum('total_survei');
        $totalResponden = collect($items)->sum('responden');

        $base = DB::table('survei')
            ->where('survei.status_submit', 1);

        $this->applyDateFilter($base, 'survei.created_at', $start, $end);

        $avgIkm = IkmService::hitungIKM(clone $base);

        return [
            'total_instansi'  => $totalInstansi,
            'instansi_aktif'  => $instansiAktif,
            'total_survei'    => $totalSurvei,
            'total_responden' => $totalResponden,
            'avg_ikm'         => $avgIkm,
            'kategori'        => $this->getIkmCategory($avgIkm),
            'periode'         => $periodLabel,
        ];
    }

    public function summary(Request $request)
    {
        [$start, $end, $periode] = $this->getDateRange($request);

        $items = $this->getInstansiRows($start, $end);
        $summary = $this->getSummaryData(
            $items,
            $this->getPeriodLabel($start, $end, $periode),
            $start,
            $end
        );

        return response()->json([
            'message' => 'OK',
            'data'    => $summary,
        ]);
    }

    public function chart(Request $request)
    {
        [$start, $end] = $this->getDateRange($request);

        $items = $this->getInstansiRows($start, $end);

        return response()->json([
            'message' => 'OK',
            'labels'  => collect($items)->pluck('nama_instansi')->values(),
            'values'  => collect($items)->pluck('nilai_ikm')->map(fn ($v) => (float) $v)->values(),
            'surveys' => collect($items)->pluck('total_survei')->values(),
        ]);
    }

    public function table(Request $request)
    {
        [$start, $end] = $this->getDateRange($request);

        $items = $this->getInstansiRows($start, $end);

        return response()->json([
            'message' => 'OK',
            'data'    => $items,
        ]);
    }

    public function export(Request $request)
    {
        $request->validate([
            'format' => ['nullable', 'in:pdf,xlsx,csv'],
        ]);

        $format = strtolower($request->query('format', 'pdf'));
        [$start, $end, $periode] = $this->getDateRange($request);

        $now = $this->nowLocal();
        $items = $this->getInstansiRows($start, $end);
        $periodLabel = $this->getPeriodLabel($start, $end, $periode);
        $summary = $this->getSummaryData($items, $periodLabel, $start, $end);

        $chartRows = collect($items)->map(function ($item, $index) {
            return [
                'No'            => $index + 1,
                'Nama Instansi' => $item['nama_instansi'] ?? '-',
                'Nilai IKM'     => $item['nilai_ikm'] ?? '0.00',
                'Total Survei'  => $item['total_survei'] ?? 0,
                'Responden'     => $item['responden'] ?? 0,
                'Status'        => $item['status'] ?? '-',
                'Kategori'      => $item['kategori'] ?? '-',
            ];
        })->toArray();

        $fileRange = ($start && $end)
            ? ($start . '_sd_' . $end)
            : $periode;

        $filename = 'laporan_super_admin_' . str_replace('-', '', $fileRange) . '_' . $now->format('Ymd_His');

        if ($format === 'pdf') {
            return Pdf::loadView('super-admin.laporan-pdf', [
                'judul'        => 'Laporan Survei Kepuasan Masyarakat',
                'items'        => $items,
                'summary'      => $summary,
                'chartRows'    => $chartRows,
                'periode'      => $periodLabel,
                'generated_at' => $now,
                'tahun'        => $now->format('Y'),
            ])->setPaper('a4', 'portrait')
              ->download($filename . '.pdf');
        }

        if ($format === 'csv') {
            $rows = [];

            $rows[] = [
                'No',
                'ID Instansi',
                'Nama Instansi',
                'Nilai IKM',
                'Kategori Instansi',
                'Total Survei',
                'Responden',
                'Status',
                'Terakhir Survei',
                'Total Instansi Global',
                'Instansi Aktif Global',
                'Total Survei Global',
                'Total Responden Global',
                'Rata-rata IKM Global',
                'Kategori Global',
                'Periode Laporan',
                'Tanggal Cetak',
            ];

            foreach ($items as $i => $it) {
                $rows[] = [
                    $i + 1,
                    $it['id_instansi'] ?? '-',
                    $it['nama_instansi'] ?? '-',
                    $it['nilai_ikm'] ?? '0.00',
                    $it['kategori'] ?? '-',
                    $it['total_survei'] ?? 0,
                    $it['responden'] ?? 0,
                    $it['status'] ?? '-',
                    $it['terakhir_survei'] ?? '-',
                    $summary['total_instansi'] ?? 0,
                    $summary['instansi_aktif'] ?? 0,
                    $summary['total_survei'] ?? 0,
                    $summary['total_responden'] ?? 0,
                    $summary['avg_ikm'] ?? 0,
                    $summary['kategori'] ?? '-',
                    $periodLabel,
                    $now->format('d-m-Y H:i'),
                ];
            }

            return Excel::download(new class($rows) implements FromArray {
                public function __construct(private array $rows) {}

                public function array(): array
                {
                    return $this->rows;
                }
            }, $filename . '.csv');
        }

        $ringkasanSheet = [
            ['Judul Laporan', 'Laporan Survei Kepuasan Masyarakat'],
            ['Periode', $periodLabel],
            ['Tanggal Cetak', $now->format('d-m-Y H:i')],
            ['Tahun', $now->format('Y')],
            ['Total Instansi', $summary['total_instansi'] ?? 0],
            ['Instansi Aktif', $summary['instansi_aktif'] ?? 0],
            ['Total Survei', $summary['total_survei'] ?? 0],
            ['Total Responden', $summary['total_responden'] ?? 0],
            ['Rata-rata IKM', $summary['avg_ikm'] ?? 0],
            ['Kategori', $summary['kategori'] ?? '-'],
        ];

        $instansiSheet = collect($items)->map(function ($item, $index) {
            return [
                'No'              => $index + 1,
                'ID Instansi'     => $item['id_instansi'] ?? '-',
                'Nama Instansi'   => $item['nama_instansi'] ?? '-',
                'Nilai IKM'       => $item['nilai_ikm'] ?? '0.00',
                'Total Survei'    => $item['total_survei'] ?? 0,
                'Responden'       => $item['responden'] ?? 0,
                'Status'          => $item['status'] ?? '-',
                'Kategori'        => $item['kategori'] ?? '-',
                'Terakhir Survei' => $item['terakhir_survei'] ?? '-',
            ];
        })->toArray();

        $grafikSheet = collect($items)->map(function ($item, $index) {
            return [
                'No'            => $index + 1,
                'Nama Instansi' => $item['nama_instansi'] ?? '-',
                'Nilai IKM'     => $item['nilai_ikm'] ?? '0.00',
            ];
        })->toArray();

        $rekapSheet = collect($items)->map(function ($item, $index) {
            return [
                'No'            => $index + 1,
                'Nama Instansi' => $item['nama_instansi'] ?? '-',
                'Total Survei'  => $item['total_survei'] ?? 0,
                'Responden'     => $item['responden'] ?? 0,
                'Status'        => $item['status'] ?? '-',
            ];
        })->toArray();

        $excelData = [
            'ringkasan'    => $ringkasanSheet,
            'instansi'     => $instansiSheet,
            'grafik_ikm'   => $grafikSheet,
            'rekap_survei' => $rekapSheet,
        ];

        return Excel::download(
            new LaporanSuperAdminExport($excelData),
            $filename . '.xlsx'
        );
    }
}