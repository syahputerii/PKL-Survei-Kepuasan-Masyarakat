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
            ->whereNull('deleted_at')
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
        $request->validate([
            'nama_layanan' => 'required|string|max:255'
        ]);

        $updated = DB::table('layanan')
            ->where('id_layanan', $id)
            ->whereNull('deleted_at')
            ->update([
                'nama_layanan' => $request->nama_layanan,
                'updated_at' => now()
            ]);

        if (!$updated) {
            return response()->json([
                'success' => false,
                'message' => 'Layanan tidak ditemukan atau sudah dihapus'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Layanan berhasil diupdate'
        ]);
    }


    /*
    =====================
    DELETE LAYANAN
    =====================
    */
    public function destroy($id)
    {
        $deleted = DB::table('layanan')
            ->where('id_layanan', $id)
            ->whereNull('deleted_at')
            ->update([
                'deleted_at' => now(),
                'deleted_by' => auth()->id(),
                'updated_at' => now()
            ]);

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'message' => 'Layanan tidak ditemukan atau sudah dihapus'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Layanan berhasil dipindahkan ke Tempat Sampah'
        ]);
    }
}