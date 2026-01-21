<?php

namespace App\Http\Controllers\Api\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RespondenController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'umur' => 'required|integer|min:1',
            'jenis_kelamin' => 'required',
            'pendidikan' => 'required',
            'pekerjaan' => 'required',
        ]);

        $id = DB::table('responden')->insertGetId([
            'nama_lengkap' => $request->nama,
            'usia' => $request->umur,
            'jenis_kelamin' => $request->jenis_kelamin,
            'pendidikan_terakhir' => $request->pendidikan,
            'pekerjaan' => $request->pekerjaan,
            'alamat' => null,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return response()->json([
            'success' => true,
            'id_responden' => $id
        ]);
    }
}
