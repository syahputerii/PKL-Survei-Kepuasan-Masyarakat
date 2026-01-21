<?php

namespace App\Http\Controllers\Masyarakat;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class MasyarakatDashboardController extends Controller
{
    public function index(Request $request)
    {
        return view('masyarakat.dashboard');
    }
}