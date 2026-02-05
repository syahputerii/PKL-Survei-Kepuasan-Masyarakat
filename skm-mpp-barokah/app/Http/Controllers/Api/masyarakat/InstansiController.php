<?php

namespace App\Http\Controllers\Api\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class InstansiController extends Controller
{
    public function index()
    {
        $instansi = DB::table('instansi')
            ->where(function ($q) {
                $q->whereNull('status')
                  ->orWhere('status', 'aktif');
            })
            ->orderBy('nama_instansi')
            ->get()
            ->map(function ($item) {

                $jumlahLayanan = DB::table('layanan')
                    ->where('id_instansi', $item->id_instansi)
                    ->count();

                return [
                    'id_instansi'      => $item->id_instansi,
                    'nama_instansi'    => $item->nama_instansi,
                    'singkatan'        => $item->singkatan,
                    'jenis_pelayanan'  => $jumlahLayanan . ' layanan'
                ];
            });

        return response()->json([
            'success' => true,
            'total' => $instansi->count(),
            'data' => $instansi
        ]);
    }
}
