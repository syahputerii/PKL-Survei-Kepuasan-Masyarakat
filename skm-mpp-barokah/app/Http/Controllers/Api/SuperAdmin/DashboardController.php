<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\IkmService;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $periode = $request->query('periode', 'bulanan');

        if (!in_array($periode, ['harian', 'bulanan', 'triwulan'])) {
            $periode = 'bulanan';
        }

        Log::info('SUPERADMIN DASHBOARD API', [
            'full_url' => $request->fullUrl(),
            'periode' => $periode,
            'query' => $request->query(),
        ]);

        $base = DB::table('survei')
            ->where('survei.status_submit', 1);

        switch ($periode) {
            case 'harian':
                $start = Carbon::today()->startOfDay();
                $end   = Carbon::today()->endOfDay();
                break;

            case 'triwulan':
                $start = Carbon::now()->startOfQuarter();
                $end   = Carbon::now()->endOfQuarter();
                break;

            case 'bulanan':
            default:
                $start = Carbon::now()->startOfMonth();
                $end   = Carbon::now()->endOfMonth();
                $periode = 'bulanan';
                break;
        }

        $base->whereBetween('survei.created_at', [$start, $end]);

        $totalSurvei = (clone $base)->count();

        $totalResponden = (clone $base)
            ->distinct()
            ->count('survei.id_responden');

        $totalInstansi = DB::table('instansi')->count();

        $avgNilai = IkmService::hitungIKM(clone $base);

        if ($periode === 'harian') {
            $grafik = (clone $base)
                ->selectRaw("HOUR(survei.created_at) as label, COUNT(*) as total")
                ->groupBy('label')
                ->orderBy('label')
                ->get()
                ->map(fn ($r) => [
                    'label' => sprintf('%02d:00', $r->label),
                    'total' => $r->total
                ]);
        } elseif ($periode === 'triwulan') {
            $grafik = (clone $base)
                ->selectRaw("DATE_FORMAT(survei.created_at, '%Y-%m') as label, COUNT(*) as total")
                ->groupBy('label')
                ->orderBy('label')
                ->get();
        } else {
            $grafik = (clone $base)
                ->selectRaw("DATE(survei.created_at) as label, COUNT(*) as total")
                ->groupBy('label')
                ->orderBy('label')
                ->get();
        }

        $topInstansi = (clone $base)
            ->join('instansi', 'instansi.id_instansi', '=', 'survei.id_instansi')
            ->leftJoin('jawaban', 'jawaban.id_survei', '=', 'survei.id_survei')
            ->selectRaw("
                instansi.nama_instansi,
                ROUND(AVG(jawaban.nilai_bintang) * 20, 2) AS rata_nilai,
                COUNT(DISTINCT survei.id_survei) AS total_survei,
                COUNT(DISTINCT survei.id_responden) AS responden
            ")
            ->groupBy('instansi.nama_instansi')
            ->orderByDesc('rata_nilai')
            ->get();

        return response()->json([
            'message' => 'OK',
            'data' => [
                'periode' => $periode,
                'cards' => [
                    'total_survei'    => $totalSurvei,
                    'total_responden' => $totalResponden,
                    'total_instansi'  => $totalInstansi,
                    'rata_rata_nilai' => $avgNilai,
                ],
                'grafik' => $grafik,
                'top_instansi' => $topInstansi,
            ],
        ]);
    }
}