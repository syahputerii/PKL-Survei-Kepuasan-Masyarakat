<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

// ==========================
// API MASYARAKAT
// ==========================
use App\Http\Controllers\Api\Masyarakat\DashboardController as MasyarakatDashboardController;
use App\Http\Controllers\Api\Masyarakat\RespondenController as MasyarakatRespondenController;
use App\Http\Controllers\Api\Masyarakat\InstansiController as MasyarakatInstansiController;
use App\Http\Controllers\Api\Masyarakat\PertanyaanController as MasyarakatPertanyaanController;
use App\Http\Controllers\Api\Masyarakat\LayananController as MasyarakatLayananController;
use App\Http\Controllers\Api\Masyarakat\SurveiController as MasyarakatSurveiController;

// ==========================
// API SUPER ADMIN
// ==========================
use App\Http\Controllers\Api\SuperAdmin\DashboardController as SuperAdminDashboardController;
use App\Http\Controllers\Api\SuperAdmin\InstansiControllerSA;
use App\Http\Controllers\Api\SuperAdmin\LayananControllerSA;
use App\Http\Controllers\Api\SuperAdmin\PertanyaanControllerSA;

/*
|--------------------------------------------------------------------------
| API MASYARAKAT
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [MasyarakatDashboardController::class, 'index']);
Route::post('/responden', [MasyarakatRespondenController::class, 'store']);
Route::get('/instansi', [MasyarakatInstansiController::class, 'index']);
Route::get('/pertanyaan', [MasyarakatPertanyaanController::class, 'index']);
Route::get('/layanan/{id_instansi}', [MasyarakatLayananController::class, 'byInstansi']);
Route::post('/survei/submit', [MasyarakatSurveiController::class, 'submit']);

/*
|--------------------------------------------------------------------------
| API SUPER ADMIN (DUMMY AUTH)
|--------------------------------------------------------------------------
| NOTE:
| - routes/api.php default-nya stateless (tidak pakai session)
| - tapi kalau middleware dummy kamu butuh session, tambahkan 'web'
|   seperti di bawah ini.
*/
Route::middleware(['web', 'dummy:super_admin'])
    ->prefix('super-admin')
    ->group(function () {

        // ===== DASHBOARD =====
        Route::get('/dashboard', [SuperAdminDashboardController::class, 'index']);

        // ===== INSTANSI =====
        Route::get('/instansi', [InstansiControllerSA::class, 'index']);
        Route::post('/instansi', [InstansiControllerSA::class, 'store']);
        Route::put('/instansi/{id}', [InstansiControllerSA::class, 'update']);
        Route::delete('/instansi/{id}', [InstansiControllerSA::class, 'destroy']);

        // ===== LAYANAN =====
        Route::get('/instansi/{id}/layanan', [LayananControllerSA::class, 'byInstansi']);
        Route::post('/instansi/{id}/layanan', [LayananControllerSA::class, 'store']);
        Route::put('/layanan/{id}', [LayananControllerSA::class, 'update']);
        Route::delete('/layanan/{id}', [LayananControllerSA::class, 'destroy']);

        // ===== PERTANYAAN =====
        Route::get('/pertanyaan', [PertanyaanControllerSA::class, 'index']);
        Route::get('/pertanyaan/{id}', [PertanyaanControllerSA::class, 'show']);
        Route::post('/pertanyaan', [PertanyaanControllerSA::class, 'store']);
        Route::put('/pertanyaan/{id}', [PertanyaanControllerSA::class, 'update']);
        Route::delete('/pertanyaan/{id}', [PertanyaanControllerSA::class, 'destroy']);
    });

/*
|--------------------------------------------------------------------------
| DEBUG (DEV ONLY)
|--------------------------------------------------------------------------
| Sesuaikan nama tabel jika berbeda.
| Kalau migrasi kamu pakai "tabel_survei" dll, ganti di sini.
*/
Route::get('/debug-db', function () {
    try {
        return [
            'survei'     => DB::table('tabel_survei')->count(),
            'responden'  => DB::table('tabel_responden')->count(),
            'instansi'   => DB::table('tabel_instansi')->count(),
        ];
    } catch (\Throwable $e) {
        return response()->json([
            'error' => true,
            'message' => 'Nama tabel debug tidak sesuai. Sesuaikan dengan DB kamu.',
            'detail' => $e->getMessage(),
        ], 500);
    }
});
