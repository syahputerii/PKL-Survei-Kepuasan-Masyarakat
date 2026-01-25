<?php

namespace App\Http\Controllers\Api\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class LayananController extends Controller
{
    public function byInstansi($id_instansi)
    {
        $data = DB::table('layanan')
            ->where('id_instansi', $id_instansi)
            ->get();

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }
}

