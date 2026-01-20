<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    public function index(Request $request)
    {
        // TODO: ganti dengan query DB nanti
        $totalAdmin = 6;
        $aktifAdmin = 6;
        $nonaktifAdmin = 0;

        return view('super-admin.pengguna', compact('totalAdmin', 'aktifAdmin', 'nonaktifAdmin'));
    }
}