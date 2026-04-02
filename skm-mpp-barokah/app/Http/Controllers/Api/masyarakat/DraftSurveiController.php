<?php

namespace App\Http\Controllers\Api\Masyarakat;

use App\Http\Controllers\Controller;
use App\Models\DraftSurvei;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DraftSurveiController extends Controller
{
    public function load(Request $request)
    {
        $request->validate([
            'draft_token' => ['required', 'string', 'max:100'],
        ]);

        $draft = DraftSurvei::where('draft_token', $request->draft_token)
            ->where('expired_at', '>', now())
            ->first();

        if (!$draft) {
            return response()->json([
                'success' => false,
                'code' => 'DRAFT_NOT_FOUND',
                'message' => 'Draft tidak ditemukan, sudah dikirim, atau sudah kedaluwarsa',
            ], 404);
        }

        $currentStep = max(1, (int) ($draft->last_step ?? 1));

        session([
            'masyarakat_flow_started' => true,
            'masyarakat_current_step' => $currentStep,
        ]);

        return response()->json([
            'success' => true,
            'data' => $draft
        ]);
    }

    public function save(Request $request)
    {
        $request->validate([
            'draft_token' => ['required', 'string', 'max:100'],
            'last_step' => ['nullable', 'integer', 'min:1', 'max:4'],

            'nama_lengkap' => ['nullable', 'string', 'max:150'],
            'usia' => ['nullable', 'integer', 'min:17', 'max:100'],
            'jenis_kelamin' => ['nullable', 'in:Laki-laki,Perempuan'],
            'pendidikan_terakhir' => ['nullable', 'in:SMA/Sederajat,D3,S1,S2,Lainnya'],
            'pekerjaan' => ['nullable', 'string', 'max:150'],
            'alamat' => ['nullable', 'string', 'max:500'],

            'id_instansi' => ['nullable', 'integer'],
            'id_layanan' => ['nullable', 'integer'],

            'jawaban_json' => ['nullable', 'array'],
            'jawaban_json.*.id_pertanyaan' => ['required_with:jawaban_json', 'integer'],
            'jawaban_json.*.nilai' => ['required_with:jawaban_json', 'integer', 'min:1', 'max:5'],

            'ikm_keseluruhan' => ['nullable', 'integer', 'min:1', 'max:5'],
            'kritik' => ['nullable', 'string'],
            'saran' => ['nullable', 'string'],
        ]);

        $draft = DraftSurvei::firstOrNew([
            'draft_token' => $request->draft_token
        ]);

        $currentStoredStep = max(1, (int) ($draft->last_step ?? 1));
        $newStep = $request->filled('last_step')
            ? max(1, (int) $request->last_step)
            : $currentStoredStep;

        $draft->last_step = max($currentStoredStep, $newStep);

        $draft->nama_lengkap = $request->has('nama_lengkap')
            ? $request->nama_lengkap
            : $draft->nama_lengkap;

        $draft->usia = $request->has('usia')
            ? $request->usia
            : $draft->usia;

        $draft->jenis_kelamin = $request->has('jenis_kelamin')
            ? $request->jenis_kelamin
            : $draft->jenis_kelamin;

        $draft->pendidikan_terakhir = $request->has('pendidikan_terakhir')
            ? $request->pendidikan_terakhir
            : $draft->pendidikan_terakhir;

        $draft->pekerjaan = $request->has('pekerjaan')
            ? $request->pekerjaan
            : $draft->pekerjaan;

        $draft->alamat = $request->has('alamat')
            ? $request->alamat
            : $draft->alamat;

        $draft->id_instansi = $request->has('id_instansi')
            ? $request->id_instansi
            : $draft->id_instansi;

        $draft->id_layanan = $request->has('id_layanan')
            ? $request->id_layanan
            : $draft->id_layanan;

        $draft->jawaban_json = $request->has('jawaban_json')
            ? $request->jawaban_json
            : $draft->jawaban_json;

        $draft->ikm_keseluruhan = $request->has('ikm_keseluruhan')
            ? $request->ikm_keseluruhan
            : $draft->ikm_keseluruhan;

        $draft->kritik = $request->has('kritik')
            ? $request->kritik
            : $draft->kritik;

        $draft->saran = $request->has('saran')
            ? $request->saran
            : $draft->saran;

        $draft->expired_at = now()->addDays(7);
        $draft->save();

        session([
            'masyarakat_flow_started' => true,
            'masyarakat_current_step' => (int) $draft->last_step,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Draft berhasil disimpan',
            'data' => $draft
        ]);
    }

    public function submit(Request $request)
    {
        $request->validate([
            'draft_token' => ['required', 'string', 'max:100'],
        ]);

        DB::beginTransaction();

        try {
            $draft = DraftSurvei::where('draft_token', $request->draft_token)
                ->where('expired_at', '>', now())
                ->lockForUpdate()
                ->first();

            if (!$draft) {
                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'code' => 'DRAFT_NOT_FOUND',
                    'message' => 'Draft tidak ditemukan atau sudah kedaluwarsa'
                ], 404);
            }

            if ((int) $draft->last_step < 4) {
                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'Tahapan survei belum selesai.'
                ], 422);
            }

            if (
                !$draft->nama_lengkap ||
                !$draft->usia ||
                !$draft->jenis_kelamin ||
                !$draft->pendidikan_terakhir ||
                !$draft->pekerjaan ||
                !$draft->alamat ||
                !$draft->id_instansi ||
                !$draft->id_layanan ||
                !$draft->ikm_keseluruhan ||
                empty($draft->jawaban_json)
            ) {
                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'Data draft belum lengkap'
                ], 422);
            }

            $idResponden = DB::table('responden')->insertGetId([
                'nama_lengkap' => $draft->nama_lengkap,
                'usia' => $draft->usia,
                'jenis_kelamin' => $draft->jenis_kelamin,
                'pendidikan_terakhir' => $draft->pendidikan_terakhir,
                'pekerjaan' => $draft->pekerjaan,
                'alamat' => $draft->alamat,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $idSurvei = DB::table('survei')->insertGetId([
                'id_responden'    => $idResponden,
                'id_instansi'     => $draft->id_instansi,
                'id_layanan'      => $draft->id_layanan,
                'ikm_keseluruhan' => $draft->ikm_keseluruhan,
                'kritik'          => $draft->kritik,
                'saran'           => $draft->saran,
                'progress'        => 100,
                'status_submit'   => 1,
                'created_at'      => now(),
                'updated_at'      => now(),
            ]);

            foreach ($draft->jawaban_json as $j) {
                DB::table('jawaban')->insert([
                    'id_survei'     => $idSurvei,
                    'id_pertanyaan' => $j['id_pertanyaan'],
                    'nilai_bintang' => $j['nilai'],
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);
            }

            $submittedDraftToken = $draft->draft_token;

            $draft->delete();

            DB::commit();

            session()->forget([
                'masyarakat_flow_started',
                'masyarakat_current_step',
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Survei berhasil dikirim',
                'data' => [
                    'id_responden' => $idResponden,
                    'id_survei' => $idSurvei,
                    'draft_token' => $submittedDraftToken,
                ]
            ], 201);

        } catch (\Throwable $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Gagal mengirim survei dari draft',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function reset(Request $request)
    {
        $request->validate([
            'draft_token' => ['required', 'string', 'max:100'],
        ]);

        $deleted = DraftSurvei::where('draft_token', $request->draft_token)->delete();

        if (!$deleted) {
            return response()->json([
                'success' => false,
                'code' => 'DRAFT_NOT_FOUND',
                'message' => 'Draft tidak ditemukan'
            ], 404);
        }

        session()->forget([
            'masyarakat_flow_started',
            'masyarakat_current_step',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Draft berhasil dihapus'
        ]);
    }
}