<?php

namespace App\Http\Controllers\Api\AdminInstansi;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardControllerIns extends Controller
{
    public function index()
    {
        /*
        =================================================
        DUMMY MODE
        =================================================
        */
        $idInstansi = DB::table('instansi')->value('id_instansi');


        /*
        =================================================
        TOTAL SURVEI DIKIRIM (penerima_survei)
        =================================================
        */
        $totalSent = DB::table('penerima_survei as p')
            ->join('layanan as l', 'l.id_layanan', '=', 'p.id_layanan')
            ->where('l.id_instansi', $idInstansi)
            ->count();

        $sentDelta = DB::table('penerima_survei as p')
            ->join('layanan as l', 'l.id_layanan', '=', 'p.id_layanan')
            ->where('l.id_instansi', $idInstansi)
            ->where('p.created_at', '>=', now()->subWeek())
            ->count();


        /*
        =================================================
        TOTAL RESPON MASUK (survei.status_submit)
        =================================================
        */
        $totalResponses = DB::table('survei')
            ->where('id_instansi', $idInstansi)
            ->where('status_submit', true)
            ->count();

        $responsesDelta = DB::table('survei')
            ->where('id_instansi', $idInstansi)
            ->where('status_submit', true)
            ->where('created_at', '>=', now()->subWeek())
            ->count();


        /*
        =================================================
        RATA-RATA IKM (ikm_keseluruhan)
        =================================================
        */
        $avgIkm = DB::table('survei')
            ->where('id_instansi', $idInstansi)
            ->where('status_submit', true)
            ->avg('ikm_keseluruhan') ?? 0;

        $ikmLastWeek = DB::table('survei')
            ->where('id_instansi', $idInstansi)
            ->where('status_submit', true)
            ->where('created_at', '<', now()->subWeek())
            ->avg('ikm_keseluruhan') ?? 0;

        $ikmDelta = $avgIkm - $ikmLastWeek;


        /*
        =================================================
        CHART 5 BULAN TERAKHIR
        =================================================
        */
        $labels = [];
        $values = [];

        for ($i = 4; $i >= 0; $i--) {

            $date = Carbon::now()->subMonths($i);

            $start = $date->copy()->startOfMonth();
            $end   = $date->copy()->endOfMonth();

            $avg = DB::table('survei')
                ->where('id_instansi', $idInstansi)
                ->where('status_submit', true)
                ->whereBetween('created_at', [$start, $end])
                ->avg('ikm_keseluruhan') ?? 0;

            $labels[] = $date->format('M');
            $values[] = round($avg, 2);
        }


        /*
        =================================================
        JSON RESPONSE
        =================================================
        */
        return response()->json([
            'totalSent'        => $totalSent,
            'sentDelta'        => $sentDelta,
            'totalResponses'   => $totalResponses,
            'responsesDelta'   => $responsesDelta,
            'avgIkm'           => round($avgIkm, 2),
            'ikmDelta'         => round($ikmDelta, 2),
            'notification'     => 'Data diperbarui otomatis.',
            'chartLabels'      => $labels,
            'chartValues'      => $values
        ]);
    }
}
