<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SuperDashboardController extends Controller
{
    public function index(Request $request)
    {
        $periode = $request->get('periode', 'bulanan');

        // TODO: ganti data dummy ini dari query DB
        $totalSurvei = 1234;
        $skorIkm = 82.5;
        $totalResponden = 1234;
        $updatedAt = now()->translatedFormat('l, d F Y');

        return view('super-admin.dashboard', compact(
            'periode',
            'totalSurvei',
            'skorIkm',
            'totalResponden',
            'updatedAt'
        ));
    }
}