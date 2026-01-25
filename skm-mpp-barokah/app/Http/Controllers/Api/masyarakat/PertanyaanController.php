<?php

namespace App\Http\Controllers\Api\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class PertanyaanController extends Controller
{
    public function index()
    {
        $data = DB::table('pertanyaan')
            ->orderBy('id_kategori')
            ->orderBy('id_pertanyaan')
            ->get()
            ->map(function($q){
                return [
                    'id_pertanyaan' => $q->id_pertanyaan,
                    'teks' => $q->teks_pertanyaan,
                ];
            });

        return response()->json([
            'success' => true,
            'total' => $data->count(),
            'data' => $data
        ]);
    }
}
