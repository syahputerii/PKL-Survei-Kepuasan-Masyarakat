<?php

namespace App\Http\Controllers\Api\Masyarakat;

use App\Http\Controllers\Controller;
use App\Services\IkmService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(): JsonResponse
    {
        /*
        =================================
        AMBIL SETTING PUBLIK
        =================================
        */
        $setting = DB::table('dashboard_settings')->first();

        $periode = 'bulanan';
        $isPublicSync = false;
        $publishedAt = null;

        if ($setting && $setting->is_public_sync) {
            $periode = $setting->public_periode ?? 'bulanan';
            $isPublicSync = true;
            $publishedAt = $setting->published_at;
        }

        /*
        =================================
        BASE QUERY
        =================================
        */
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

        /*
        =================================
        HITUNG IKM & DATA PUBLIK
        =================================
        */
        $ikm = IkmService::hitungIKM(clone $base);
        $mutu = IkmService::kategoriMutu($ikm);

        $totalResponden = (clone $base)
            ->distinct()
            ->count('survei.id_responden');

        $lastUpdate = (clone $base)
            ->max('survei.updated_at');

        return response()->json([
            'ikm' => $ikm,
            'mutu' => $mutu,
            'total_responden' => $totalResponden,
            'last_update' => $lastUpdate,
            'meta' => [
                'periode_aktif' => $periode,
                'is_public_sync' => $isPublicSync,
                'published_at' => $publishedAt,
            ],
        ]);
    }
}