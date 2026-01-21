<?php

namespace App\Http\Controllers\Api\Masyarakat;

use App\Http\Controllers\Controller;
use App\Services\IkmService;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $ikm = IkmService::hitungIKM();
        $mutu = IkmService::kategoriMutu($ikm);

        $totalResponden = DB::table('survei')
            ->where('status_submit', 1)
            ->distinct('id_responden')
            ->count('id_responden');

        $lastUpdate = DB::table('survei')
            ->where('status_submit', 1)
            ->max('updated_at');

        return response()->json([
            'ikm' => $ikm,
            'mutu' => $mutu,
            'total_responden' => $totalResponden,
            'last_update' => $lastUpdate
        ]);
    }
}
