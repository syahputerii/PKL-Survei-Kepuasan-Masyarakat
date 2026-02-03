<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InstansiController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama_instansi' => 'required|string|max:255',
            'singkatan'     => 'nullable|string|max:50',
            'layanan'       => 'required|array|min:1',
        ]);

        DB::beginTransaction();

        try {

            // ======================
            // INSERT INSTANSI
            // ======================
            $idInstansi = DB::table('instansi')->insertGetId([
                'nama_instansi' => $request->nama_instansi,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now()
            ]);

            // ======================
            // INSERT LAYANAN
            // ======================
            foreach ($request->layanan as $namaLayanan) {

                if (!trim($namaLayanan)) continue;

                DB::table('layanan')->insert([
                    'nama_layanan' => $namaLayanan,
                    'id_instansi'  => $idInstansi,
                    'created_at'   => now(),
                    'updated_at'   => now()
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Instansi berhasil ditambahkan'
            ]);

        } catch (\Exception $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
