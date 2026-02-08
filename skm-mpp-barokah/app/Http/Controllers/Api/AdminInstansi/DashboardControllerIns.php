<?php

namespace App\Http\Controllers\Api\AdminInstansi;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardControllerIns extends Controller
{
    public function index()
    {
        // ambil dari dummy session (bukan auth())
        $idInstansi = session('dummy_id_instansi') ?? 1;

        /*
        =========================
        TOTAL SURVEI DIKIRIM (WA)
        =========================
        */
        $totalSent = DB::table('penerima_survei')
            ->join('layanan', 'penerima_survei.id_layanan', '=', 'layanan.id_layanan')
            ->where('layanan.id_instansi', $idInstansi)
            ->count();

        $sentDelta = DB::table('penerima_survei')
            ->join('layanan', 'penerima_survei.id_layanan', '=', 'layanan.id_layanan')
            ->where('layanan.id_instansi', $idInstansi)
            ->where('penerima_survei.created_at', '>=', now()->subWeek())
            ->count();


        /*
        =========================
        TOTAL RESPON MASUK
        =========================
        */
        $totalResponses = DB::table('survei')
            ->where('id_instansi', $idInstansi)
            ->where('status_submit', 1)
            ->count();

        $responsesDelta = DB::table('survei')
            ->where('id_instansi', $idInstansi)
            ->where('status_submit', 1)
            ->where('created_at', '>=', now()->subWeek())
            ->count();


        /*
        =========================
        RATA-RATA IKM
        =========================
        */
        $avgIkm = DB::table('survei')
            ->where('id_instansi', $idInstansi)
            ->where('status_submit', 1)
            ->avg('ikm_keseluruhan') ?? 0;


        /*
        =========================
        NOTIF IKM RENDAH
        =========================
        */
        $notification = null;

        if ($avgIkm <= 3 && $avgIkm > 0) {
            $notification = "⚠ Nilai IKM rendah. Perlu evaluasi layanan.";
        }


        /*
        =========================
        CHART BULANAN
        =========================
        */
        $labels = [];
        $values = [];

        for ($i = 4; $i >= 0; $i--) {

            $date = Carbon::now()->subMonths($i);

            $avg = DB::table('survei')
                ->where('id_instansi', $idInstansi)
                ->where('status_submit', 1)
                ->whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->avg('ikm_keseluruhan') ?? 0;

            $labels[] = $date->format('M');
            $values[] = round($avg, 2);
        }


        return response()->json([
            'totalSent'        => $totalSent,
            'sentDelta'        => $sentDelta,
            'totalResponses'   => $totalResponses,
            'responsesDelta'   => $responsesDelta,
            'avgIkm'           => round($avgIkm, 2),
            'notification'     => $notification,
            'chartLabels'      => $labels,
            'chartValues'      => $values
        ]);
    }
}
