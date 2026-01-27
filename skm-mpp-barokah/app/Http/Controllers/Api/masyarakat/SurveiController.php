<?php

namespace App\Http\Controllers\Api\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SurveiController extends Controller
{
    public function submit(Request $request)
    {
        $request->validate([
            'id_responden'      => 'required|integer',
            'id_instansi'       => 'required|integer',
            'id_layanan'        => 'required|integer',
            'ikm_keseluruhan'   => 'required|integer|min:1|max:5',
            'jawaban'           => 'required|array|min:1'
        ]);

        DB::beginTransaction();

        try {

            // 1. Insert ke tabel survei
            $idSurvei = DB::table('survei')->insertGetId([
                'id_responden'      => $request->id_responden,
                'id_instansi'       => $request->id_instansi,
                'id_layanan'        => $request->id_layanan,
                'ikm_keseluruhan'   => $request->ikm,
                'kritik'            => $request->kritik,
                'saran'             => $request->saran,
                'progress'          => 100,
                'status_submit'     => true,
                'created_at'        => now(),
                'updated_at'        => now(),
            ]);

            // 2. Insert jawaban
            foreach ($request->jawaban as $j) {
                DB::table('jawaban')->insert([
                    'id_survei'     => $idSurvei,
                    'id_pertanyaan' => $j['id_pertanyaan'],
                    'nilai_bintang' => $j['nilai'],
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Survei berhasil disimpan'
            ]);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan survei',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
