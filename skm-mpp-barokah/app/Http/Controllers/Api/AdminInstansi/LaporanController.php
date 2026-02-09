<?php

namespace App\Http\Controllers\Api\AdminInstansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function summary(Request $request)
    {
        // Nanti akan diganti query DB real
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
}