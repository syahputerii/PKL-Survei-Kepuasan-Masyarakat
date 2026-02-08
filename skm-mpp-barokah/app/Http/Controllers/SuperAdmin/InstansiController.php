<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InstansiController extends Controller
{
    public function index(Request $request)
    {
        // Ambil data instansi + total layanan & total survei (mirip controller API)
        $instansi = DB::table('instansi as i')
            ->leftJoin('layanan as l', 'i.id_instansi', '=', 'l.id_instansi')
            ->leftJoin('survei as s', 'i.id_instansi', '=', 's.id_instansi')
            ->select(
                'i.id_instansi',
                'i.nama_instansi',
                'i.singkatan',
                'i.status',
                DB::raw('COUNT(DISTINCT l.id_layanan) as total_layanan'),
                DB::raw('COUNT(DISTINCT s.id_survei) as total_survei')
            )
            ->groupBy(
                'i.id_instansi',
                'i.nama_instansi',
                'i.singkatan',
                'i.status'
            )
            ->orderBy('i.nama_instansi')
            ->get();

        // Statistik ringkas (tanpa statis)
        $totalInstansi = $instansi->count();
        $aktifInstansi = $instansi->where('status', 'aktif')->count();

        return view('super-admin.instansi', compact(
            'totalInstansi',
            'aktifInstansi',
            'instansi'
        ));
    }
}