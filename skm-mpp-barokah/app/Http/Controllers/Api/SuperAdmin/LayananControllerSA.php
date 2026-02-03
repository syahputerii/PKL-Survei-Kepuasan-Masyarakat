<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class LayananControllerSA extends Controller
{
    /*
    =====================
    LIST LAYANAN
    =====================
    */
    public function byInstansi($id)
    {
        $data = DB::table('layanan')
            ->where('id_instansi', $id)
            ->orderBy('nama_layanan')
            ->get();

        return response()->json([
            'success' => true,
            'data' => $data
        ]);
    }


    /*
    =====================
    TAMBAH LAYANAN
    =====================
    */
    public function store(Request $request, $id)
    {
        $request->validate([
            'nama_layanan' => 'required|string|max:255'
        ]);

        DB::table('layanan')->insert([
            'id_instansi' => $id,
            'nama_layanan' => $request->nama_layanan,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return response()->json(['success' => true]);
    }


    /*
    =====================
    EDIT LAYANAN
    =====================
    */
    public function update(Request $request, $id)
    {
        DB::table('layanan')
            ->where('id_layanan', $id)
            ->update([
                'nama_layanan' => $request->nama_layanan,
                'updated_at' => now()
            ]);

        return response()->json(['success' => true]);
    }


    /*
    =====================
    DELETE LAYANAN
    =====================
    */
    public function destroy($id)
    {
        DB::table('layanan')
            ->where('id_layanan', $id)
            ->delete();

        return response()->json(['success' => true]);
    }
}
