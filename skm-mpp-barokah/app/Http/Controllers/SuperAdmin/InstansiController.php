<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class InstansiController extends Controller
{
    public function index(Request $request)
    {
        // TODO: ganti dengan query DB nanti
        $totalInstansi = 5;
        $aktifInstansi = 5;

        return view('super-admin.instansi', compact('totalInstansi', 'aktifInstansi'));
    }
}