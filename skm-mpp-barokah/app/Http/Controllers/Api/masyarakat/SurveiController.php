<?php

namespace App\Http\Controllers\Api\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class SurveiController extends Controller
{
    public function submit(Request $request)
    {
        $validated = $request->validate([
            'id_responden'      => ['required','integer'],
            'id_instansi'       => ['required','integer'],
            'id_layanan'        => ['required','integer'],
            'ikm_keseluruhan'   => ['required','integer','min:1','max:5'],
            'kritik'            => ['nullable','string'],
            'saran'             => ['nullable','string'],
            'jawaban'           => ['required','array','min:1'],
            'jawaban.*.id_pertanyaan' => ['required','integer'],
            'jawaban.*.nilai'         => ['required','integer','min:1','max:5'],
        ]);

        DB::beginTransaction();

        try {
            // 1) Insert survei
            $idSurvei = DB::table('survei')->insertGetId([
                'id_responden'    => $validated['id_responden'],
                'id_instansi'     => $validated['id_instansi'],
                'id_layanan'      => $validated['id_layanan'],
                'ikm_keseluruhan' => $validated['ikm_keseluruhan'], // FIX!
                'kritik'          => $validated['kritik'] ?? null,
                'saran'           => $validated['saran'] ?? null,
                'progress'        => 100,
                'status_submit'   => 1,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);

            // 2) Insert jawaban
            foreach ($validated['jawaban'] as $j) {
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
                'message' => 'Survei berhasil disimpan',
                'data' => ['id_survei' => $idSurvei]
            ], 201);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal menyimpan survei',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}
