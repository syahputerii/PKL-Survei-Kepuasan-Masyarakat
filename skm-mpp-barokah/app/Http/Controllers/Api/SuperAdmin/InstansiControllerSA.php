<?php

namespace App\Http\Controllers\Api\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class InstansiControllerSA extends Controller
{
    /*
    =========================
    LIST INSTANSI (tabel)
    =========================
    */
    public function index()
    {
        $data = DB::table('instansi as i')
            ->leftJoin('layanan as l', function ($join) {
                $join->on('i.id_instansi', '=', 'l.id_instansi')
                    ->whereNull('l.deleted_at');
            })
            ->leftJoin('survei as s', 'i.id_instansi', '=', 's.id_instansi')
            ->whereNull('i.deleted_at')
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

        return response()->json([
            'success' => true,
            'total' => $data->count(),
            'data' => $data
        ]);
    }


    /*
    =========================
    TAMBAH INSTANSI
    =========================
    */
    public function store(Request $request)
    {
        $request->validate([
            'nama_instansi' => 'required|string|max:255',
            'singkatan' => 'nullable|string|max:50',
            'layanan' => 'required|string'
        ]);

        DB::beginTransaction();

        try {

            $id = DB::table('instansi')->insertGetId([
                'nama_instansi' => $request->nama_instansi,
                'singkatan' => $request->singkatan,
                'status' => 'aktif',
                'created_at' => now(),
                'updated_at' => now()
            ], 'id_instansi');

            $rows = preg_split('/\r\n|\r|\n/', $request->layanan);

            foreach ($rows as $row) {
                $nama = trim($row);

                if ($nama !== '') {
                    DB::table('layanan')->insert([
                        'id_instansi' => $id,
                        'nama_layanan' => $nama,
                        'created_at' => now(),
                        'updated_at' => now()
                    ]);
                }
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Instansi berhasil ditambahkan'
            ]);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }


    /*
    =========================
    EDIT INSTANSI
    =========================
    */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_instansi' => 'required|string|max:255',
            'singkatan' => 'nullable|string|max:50',
            'status' => 'required|in:aktif,nonaktif'
        ]);

        $updated = DB::table('instansi')
            ->where('id_instansi', $id)
            ->whereNull('deleted_at')
            ->update([
                'nama_instansi' => $request->nama_instansi,
                'singkatan' => $request->singkatan,
                'status' => $request->status,
                'updated_at' => now()
            ]);

        if (!$updated) {
            return response()->json([
                'success' => false,
                'message' => 'Instansi tidak ditemukan atau sudah dihapus'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Instansi berhasil diupdate'
        ]);
    }


    /*
    =========================
    HAPUS INSTANSI
    =========================
    */
    public function destroy($id)
    {
        DB::beginTransaction();

        try {

            $deleted = DB::table('instansi')
                ->where('id_instansi', $id)
                ->whereNull('deleted_at')
                ->update([
                    'deleted_at' => now(),
                    'deleted_by' => auth()->id(),
                    'updated_at' => now()
                ]);

            if (!$deleted) {
                DB::rollBack();

                return response()->json([
                    'success' => false,
                    'message' => 'Instansi tidak ditemukan atau sudah dihapus'
                ], 404);
            }

            /*
            =========================
            SOFT DELETE LAYANAN TERKAIT
            =========================
            Jika instansi dipindahkan ke Tempat Sampah,
            layanan yang berada di dalam instansi tersebut
            juga ikut dipindahkan ke Tempat Sampah.
            */
            DB::table('layanan')
                ->where('id_instansi', $id)
                ->whereNull('deleted_at')
                ->update([
                    'deleted_at' => now(),
                    'deleted_by' => auth()->id(),
                    'updated_at' => now()
                ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Instansi berhasil dipindahkan ke Tempat Sampah'
            ]);

        } catch (\Throwable $e) {

            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }
}