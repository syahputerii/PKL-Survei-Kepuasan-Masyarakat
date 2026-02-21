<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Services\IkmService;

class DashboardController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $periode = $request->query('periode', 'bulanan');

        /*
        =================================
        BASE QUERY (WAJIB CLONEABLE)
        =================================
        */
        $base = DB::table('survei')
            ->where('survei.status_submit', 1);

        /*
        =================================
        FILTER PERIODE
        =================================
        */
        switch ($periode) {
            case 'harian':
                $base->whereDate('survei.created_at', now()->toDateString());
                break;

            case 'triwulan':
                $base->where('survei.created_at', '>=', now()->subMonths(3));
                break;

            default: // bulanan
                $base->whereMonth('survei.created_at', now()->month)
                     ->whereYear('survei.created_at', now()->year);
                $periode = 'bulanan';
        }

        /*
        =================================
        CARDS
        =================================
        */
        $totalSurvei = (clone $base)->count();

        $totalResponden = (clone $base)
            ->distinct('survei.id_responden')
            ->count('survei.id_responden');

        $totalInstansi = DB::table('instansi')->count();

        /*
        =================================
        IKM (0–100)
        =================================
        */
        $avgNilai = IkmService::hitungIKM(clone $base);

        /*
        =================================
        GRAFIK
        =================================
        */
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
                ->selectRaw("DATE_FORMAT(survei.created_at,'%Y-%m') as label, COUNT(*) as total")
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

        /*
        =================================
        TABLE INSTANSI
        =================================
        */
        $topInstansi = (clone $base)
            ->join('instansi', 'instansi.id_instansi', '=', 'survei.id_instansi')
            ->selectRaw("
                instansi.nama_instansi,
                ROUND(AVG(survei.ikm_keseluruhan), 2) AS rata_nilai,
                COUNT(*) AS total_survei,
                COUNT(DISTINCT survei.id_responden) AS responden
            ")
            ->groupBy('instansi.nama_instansi')
            ->orderByDesc('rata_nilai')
            ->get();

        /*
        =================================
        RESPONSE FINAL (STABIL UNTUK JS)
        =================================
        */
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