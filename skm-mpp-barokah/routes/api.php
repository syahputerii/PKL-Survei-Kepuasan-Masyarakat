<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

use App\Http\Controllers\Api\Masyarakat\DashboardController;
use App\Http\Controllers\Api\Masyarakat\RespondenController;
use App\Http\Controllers\Api\Masyarakat\InstansiController;
use App\Http\Controllers\Api\Masyarakat\PertanyaanController;
use App\Http\Controllers\Api\Masyarakat\LayananController;
use App\Http\Controllers\Api\Masyarakat\SurveiController;

// Super Admin
use App\Http\Controllers\Api\SuperAdmin\DashboardController as SuperAdminDashboardApi;
use App\Http\Controllers\Api\SuperAdmin\InstansiControllerSA;
use App\Http\Controllers\Api\SuperAdmin\LayananControllerSA;
use App\Http\Controllers\Api\SuperAdmin\PertanyaanControllerSA;

/*
|--------------------------------------------------------------------------
| API MASYARAKAT
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [DashboardController::class, 'index']);
Route::post('/responden', [RespondenController::class, 'store']);
Route::get('/instansi', [InstansiController::class, 'index']);
Route::get('/pertanyaan', [PertanyaanController::class, 'index']);
Route::get('/layanan/{id_instansi}', [LayananController::class, 'byInstansi']);
Route::post('/survei/submit', [SurveiController::class, 'submit']);

/*
|--------------------------------------------------------------------------
| API SUPER ADMIN (DUMMY)  ✅ FIX 401
|--------------------------------------------------------------------------
| URL: /api/super-admin/dashboard
*/
Route::middleware('dummy:super_admin')
    ->get('/super-admin/dashboard', [SuperAdminDashboardApi::class, 'index']);

<<<<<<< Updated upstream
Route::middleware('dummy:super_admin')->group(function () {
=======
Route::middleware(['web', 'dummy:super_admin'])
    ->prefix('super-admin')
    ->group(function () {
>>>>>>> Stashed changes

         Route::get('/dashboard', [SuperAdminDashboardApi::class, 'index']);

    // ===== INSTANSI =====
    Route::get('/super-admin/instansi', [InstansiControllerSA::class, 'index']);
    Route::post('/super-admin/instansi', [InstansiControllerSA::class, 'store']);
    Route::put('/super-admin/instansi/{id}', [InstansiControllerSA::class, 'update']);
    Route::delete('/super-admin/instansi/{id}', [InstansiControllerSA::class, 'destroy']);

    // ===== LAYANAN =====
    Route::get('/super-admin/instansi/{id}/layanan', [LayananControllerSA::class, 'byInstansi']);
    Route::post('/super-admin/instansi/{id}/layanan', [LayananControllerSA::class, 'store']);
    Route::put('/super-admin/layanan/{id}', [LayananControllerSA::class, 'update']);
    Route::delete('/super-admin/layanan/{id}', [LayananControllerSA::class, 'destroy']);

    // ===== PERTANYAAN =====
    Route::get('/pertanyaan', [PertanyaanControllerSA::class, 'index']);
    Route::get('/pertanyaan/{id}', [PertanyaanControllerSA::class, 'show']);
    Route::post('/pertanyaan', [PertanyaanControllerSA::class, 'store']);
    Route::put('/pertanyaan/{id}', [PertanyaanControllerSA::class, 'update']);
    Route::delete('/pertanyaan/{id}', [PertanyaanControllerSA::class, 'destroy']);

});

/*
|--------------------------------------------------------------------------
| DEBUG
|--------------------------------------------------------------------------
*/
Route::get('/debug-db', function () {
    return [
        'survei' => DB::table('survei')->count(),
        'responden' => DB::table('responden')->count(),
        'instansi' => DB::table('instansi')->count(),
    ];
});
