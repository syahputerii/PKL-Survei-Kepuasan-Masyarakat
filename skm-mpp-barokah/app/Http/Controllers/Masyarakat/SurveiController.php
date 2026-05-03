<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class SurveiController extends Controller
{
    public function index(Request $request)
    {
        return view('masyarakat.survei');
    }

    public function scanInstansi(Request $request, $id_instansi)
    {
        $query = DB::table('instansi')
            ->where('id_instansi', $id_instansi);

        if (Schema::hasColumn('instansi', 'deleted_at')) {
            $query->whereNull('deleted_at');
        }

        $instansi = $query->first();

        if (!$instansi) {
            return redirect()
                ->route('masyarakat.dashboard')
                ->with('error', 'Instansi dari QR Code tidak ditemukan.');
        }

        if (
            isset($instansi->status) &&
            strtolower((string) $instansi->status) !== 'aktif'
        ) {
            return redirect()
                ->route('masyarakat.dashboard')
                ->with('error', 'Instansi dari QR Code sedang tidak aktif.');
        }

        session([
            'masyarakat_flow_started' => true,
            'masyarakat_current_step' => 1,

            'qr_auto_select_instansi' => true,
            'qr_id_instansi' => (int) $instansi->id_instansi,
            'qr_nama_instansi' => $instansi->nama_instansi ?? null,
        ]);

        return redirect()->route('masyarakat.data-responden');
    }
}