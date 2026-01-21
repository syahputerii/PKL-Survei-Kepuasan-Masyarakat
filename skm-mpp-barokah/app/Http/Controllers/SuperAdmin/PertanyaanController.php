<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PertanyaanController extends Controller
{
    public function index(Request $request)
    {
        // Saat ini blade kamu pakai @for dummy, jadi tidak butuh data apa pun.
        // Kalau nanti sudah pakai DB, kirim $pertanyaans ke view.
        return view('super-admin.pertanyaan');
    }
}