<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Masyarakat\DashboardController;
use App\Http\Controllers\Api\Masyarakat\RespondenController;
use App\Http\Controllers\Api\Masyarakat\InstansiController;
use App\Http\Controllers\Api\Masyarakat\PertanyaanController;
use App\Http\Controllers\Api\Masyarakat\LayananController;
use App\Http\Controllers\Api\Masyarakat\SurveiController;

use App\Http\Controllers\Api\SuperAdmin\DashboardController as SuperAdminDashboardApi;

Route::get('/dashboard', [DashboardController::class, 'index']);
Route::post('/responden', [RespondenController::class, 'store']);
Route::get('/instansi', [InstansiController::class, 'index']);
Route::get('/pertanyaan', [PertanyaanController::class, 'index']);
Route::get('/layanan/{id_instansi}', [LayananController::class, 'byInstansi']);
Route::post('/survei/submit', [SurveiController::class, 'submit']);

Route::middleware(['auth:web', 'role:super_admin'])
    ->get('/super-admin/dashboard', [\App\Http\Controllers\Api\SuperAdmin\DashboardController::class, 'index']);



use Illuminate\Support\Facades\DB;

Route::get('/debug-db', function () {
    return [
        'survei' => DB::table('survei')->count(),
        'responden' => DB::table('responden')->count(),
        'instansi' => DB::table('instansi')->count(),
    ];
});
