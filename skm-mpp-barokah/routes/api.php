<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| API AUTH (mengarah ke LoginController WEB yang sudah ada)
|--------------------------------------------------------------------------
| Catatan:
| - Controller ini aslinya untuk web (redirect + captcha + session)
| - Kalau dipanggil via /api, response-nya bisa tidak ideal untuk API.
*/
use App\Http\Controllers\Auth\LoginController as ApiLoginController;

Route::prefix('auth')->group(function () {
    Route::post('/login', [ApiLoginController::class, 'login']);
    Route::post('/logout', [ApiLoginController::class, 'logout']);

    // ✅ gunakan Auth facade agar Intelephense tidak error
    Route::get('/me', function () {
        $user = Auth::guard('admin')->user() ?? Auth::user();

        return response()->json([
            'message' => 'OK',
            'data' => $user,
        ]);
    });
});

/*
|--------------------------------------------------------------------------
| API MASYARAKAT (PUBLIC)
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Api\Masyarakat\DashboardController as MasyarakatDashboardController;
use App\Http\Controllers\Api\Masyarakat\RespondenController as MasyarakatRespondenController;
use App\Http\Controllers\Api\Masyarakat\InstansiController as MasyarakatInstansiController;
use App\Http\Controllers\Api\Masyarakat\PertanyaanController as MasyarakatPertanyaanController;
use App\Http\Controllers\Api\Masyarakat\LayananController as MasyarakatLayananController;
use App\Http\Controllers\Api\Masyarakat\SurveiController as MasyarakatSurveiController;

Route::get('/dashboard', [MasyarakatDashboardController::class, 'index']);
Route::post('/responden', [MasyarakatRespondenController::class, 'store']);
Route::get('/instansi', [MasyarakatInstansiController::class, 'index']);
Route::get('/pertanyaan', [MasyarakatPertanyaanController::class, 'index']);
Route::get('/layanan/{id_instansi}', [MasyarakatLayananController::class, 'byInstansi']);
Route::post('/survei/submit', [MasyarakatSurveiController::class, 'submit']);

/*
|--------------------------------------------------------------------------
| API SUPER ADMIN (AUTH DB - SESSION)
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Api\SuperAdmin\DashboardController as SuperAdminDashboardController;
use App\Http\Controllers\Api\SuperAdmin\InstansiControllerSA;
use App\Http\Controllers\Api\SuperAdmin\LayananControllerSA;
use App\Http\Controllers\Api\SuperAdmin\PertanyaanControllerSA;
use App\Http\Controllers\Api\SuperAdmin\PenggunaControllerSA;
use App\Http\Controllers\Api\SuperAdmin\LaporanControllerSA;

Route::prefix('super-admin')
    ->middleware(['web', 'auth:admin', 'role:super_admin'])
    ->group(function () {

        Route::get('/dashboard', [SuperAdminDashboardController::class, 'index']);

        Route::get('/laporan/export', [LaporanControllerSA::class, 'export']);

        Route::get('/instansi', [InstansiControllerSA::class, 'index']);
        Route::post('/instansi', [InstansiControllerSA::class, 'store']);
        Route::put('/instansi/{id}', [InstansiControllerSA::class, 'update']);
        Route::delete('/instansi/{id}', [InstansiControllerSA::class, 'destroy']);

        Route::get('/instansi/{id}/layanan', [LayananControllerSA::class, 'byInstansi']);
        Route::post('/instansi/{id}/layanan', [LayananControllerSA::class, 'store']);
        Route::put('/layanan/{id}', [LayananControllerSA::class, 'update']);
        Route::delete('/layanan/{id}', [LayananControllerSA::class, 'destroy']);

        Route::get('/pertanyaan', [PertanyaanControllerSA::class, 'index']);
        Route::get('/pertanyaan/{id}', [PertanyaanControllerSA::class, 'show']);
        Route::post('/pertanyaan', [PertanyaanControllerSA::class, 'store']);
        Route::put('/pertanyaan/{id}', [PertanyaanControllerSA::class, 'update']);
        Route::delete('/pertanyaan/{id}', [PertanyaanControllerSA::class, 'destroy']);
        Route::patch('/pertanyaan/{id}/toggle-public', [PertanyaanControllerSA::class, 'togglePublic']);
        Route::post('/pertanyaan/reorder', [PertanyaanControllerSA::class, 'reorder']);

        Route::get('/pengguna', [PenggunaControllerSA::class, 'index']);
        Route::get('/pengguna/instansi-list', [PenggunaControllerSA::class, 'instansiList']);

        Route::get('/pengguna/{id}', [PenggunaControllerSA::class, 'show']);
        Route::post('/pengguna', [PenggunaControllerSA::class, 'store']);
        Route::put('/pengguna/{id}', [PenggunaControllerSA::class, 'update']);
        Route::delete('/pengguna/{id}', [PenggunaControllerSA::class, 'destroy']);
        Route::patch('/pengguna/{id}/toggle-status', [PenggunaControllerSA::class, 'toggleStatus']);
        Route::post('/pengguna/{id}/reset-password', [PenggunaControllerSA::class, 'resetPassword']);
    });

/*
|--------------------------------------------------------------------------
| API ADMIN INSTANSI (AUTH DB - SESSION)
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Api\AdminInstansi\DashboardControllerIns;
use App\Http\Controllers\Api\AdminInstansi\LaporanController as LaporanControllerIns;
use App\Http\Controllers\Api\AdminInstansi\ProfilControllerIns;

Route::prefix('admin-instansi')
    ->middleware(['web', 'auth:admin', 'role:admin_instansi'])
    ->group(function () {

        // Profil & ganti password: tetap boleh walau belum verified
        Route::get('/profil', [ProfilControllerIns::class, 'show']);
        Route::post('/profil/password', [ProfilControllerIns::class, 'updatePassword']);

        // Dashboard & export: wajib verified
        Route::middleware(['verified'])->group(function () {
            Route::get('/dashboard', [DashboardControllerIns::class, 'index']);
            Route::get('/laporan/export', [LaporanControllerIns::class, 'export']);
        });
    });

/*
|--------------------------------------------------------------------------
| DEBUG (DEV ONLY)
|--------------------------------------------------------------------------
*/
Route::get('/debug-db', function () {
    try {
        return [
            'survei'     => DB::table('survei')->count(),
            'responden'  => DB::table('responden')->count(),
            'instansi'   => DB::table('instansi')->count(),
        ];
    } catch (\Throwable $e) {
        return response()->json([
            'error' => true,
            'message' => 'Nama tabel debug tidak sesuai. Sesuaikan dengan DB kamu.',
            'detail' => $e->getMessage(),
        ], 500);
    }
});