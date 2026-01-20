<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PilihInstansiController extends Controller
{
    public function index(Request $request)
    {
        return view('masyarakat.pilih-instansi');
    }
}