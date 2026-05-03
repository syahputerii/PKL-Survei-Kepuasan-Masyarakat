<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PilihInstansiController extends Controller
{
    public function index(Request $request)
    {
        return view('masyarakat.pilih-instansi', [
            'qrInstansiId' => session('qr_instansi_id'),
            'isFromQr'     => session('qr_instansi_active', false),
        ]);
    }

    public function scanInstansi($id_instansi)
    {
        session([
            'masyarakat_flow_started' => true,
            'masyarakat_current_step' => 2,

            // Penanda bahwa halaman ini dibuka dari QR admin instansi
            'qr_instansi_id'     => (int) $id_instansi,
            'qr_instansi_active' => true,
        ]);

        return redirect()->route('masyarakat.pilih-instansi');
    }
}