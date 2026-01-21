<?php

namespace App\Http\Controllers\AdminInstansi;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        // KPI dummy agar Blade tidak error
        $kpi = [
            'total_respondents' => 0,
            'period' => ($request->start_date && $request->end_date)
                ? ($request->start_date . ' s/d ' . $request->end_date)
                : 'Semua periode',
            'avg_ikm' => 0,
            'category' => 'Belum ada data',
            'response_rate' => 0,
            'sent_count' => 0,
        ];

        // Chart dummy
        $chartService = [
            ['label' => 'Pelayanan', 'value' => 0],
            ['label' => 'Perizinan', 'value' => 0],
        ];

        $chartSatisfaction = [
            ['label' => 'Sangat Puas', 'value' => 0],
            ['label' => 'Puas', 'value' => 0],
            ['label' => 'Cukup Puas', 'value' => 0],
            ['label' => 'Tidak Puas', 'value' => 0],
            ['label' => 'Sangat Tidak Puas', 'value' => 0],
        ];

        $respondents = []; // nanti dari DB

        return view('admin-instansi.laporan', compact(
            'kpi',
            'chartService',
            'chartSatisfaction',
            'respondents'
        ));
    }
}