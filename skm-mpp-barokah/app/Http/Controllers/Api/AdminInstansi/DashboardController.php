<?php

namespace App\Http\Controllers\Api\AdminInstansi;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardControllerIns extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $idInstansi = $user->id_instansi; // pastikan user punya kolom ini

        /* =================================================
           TOTAL SURVEI DIKIRIM
        ================================================= */
        $totalSent = DB::table('survei_kirim')
            ->where('id_instansi', $idInstansi)
            ->count();

        $sentDelta = DB::table('survei_kirim')
            ->where('id_instansi', $idInstansi)
            ->where('created_at', '>=', now()->subWeek())
            ->count();


        /* =================================================
           TOTAL RESPON MASUK
        ================================================= */
        $totalResponses = DB::table('respon')
            ->where('id_instansi', $idInstansi)
            ->count();

        $responsesDelta = DB::table('respon')
            ->where('id_instansi', $idInstansi)
            ->where('created_at', '>=', now()->subWeek())
            ->count();


        /* =================================================
           RATA-RATA IKM
        ================================================= */
        $avgIkm = DB::table('respon')
            ->where('id_instansi', $idInstansi)
            ->avg('nilai_ikm') ?? 0;

        $ikmLastWeek = DB::table('respon')
            ->where('id_instansi', $idInstansi)
            ->where('created_at', '<', now()->subWeek())
            ->avg('nilai_ikm') ?? 0;

        $ikmDelta = $avgIkm - $ikmLastWeek;


        /* =================================================
           CHART 5 BULAN TERAKHIR
        ================================================= */
        $labels = [];
        $values = [];

        for ($i = 4; $i >= 0; $i--) {

            $date = Carbon::now()->subMonths($i);

            $start = $date->copy()->startOfMonth();
            $end   = $date->copy()->endOfMonth();

            $avg = DB::table('respon')
                ->where('id_instansi', $idInstansi)
                ->whereBetween('created_at', [$start, $end])
                ->avg('nilai_ikm') ?? 0;

            $labels[] = $date->format('M');
            $values[] = round($avg, 2);
        }


        /* =================================================
           RESPONSE
        ================================================= */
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
