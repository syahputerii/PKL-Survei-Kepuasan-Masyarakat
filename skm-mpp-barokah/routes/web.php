<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Masyarakat\MasyarakatDashboardController;
use App\Http\Controllers\Masyarakat\DataRespondenController;
use App\Http\Controllers\Masyarakat\PilihInstansiController;
use App\Http\Controllers\Masyarakat\SurveiController;
use App\Http\Controllers\Masyarakat\KritikSaranController;use App\Http\Controllers\Api\Masyarakat\RespondenController;

use App\Http\Controllers\AdminInstansi\AdminDashboardController;
use App\Http\Controllers\AdminInstansi\PenerimaController;
use App\Http\Controllers\AdminInstansi\LaporanController;
use App\Http\Controllers\SuperAdmin\SuperDashboardController;
use App\Http\Controllers\SuperAdmin\InstansiController;
use App\Http\Controllers\SuperAdmin\PertanyaanController;
use App\Http\Controllers\SuperAdmin\PenggunaController;

/*
|--------------------------------------------------------------------------
| AUTH ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.perform');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| ROUTES MASYARAKAT (PUBLIC)
|--------------------------------------------------------------------------
*/
Route::name('masyarakat.')
    ->group(function () {
        Route::get('/', [MasyarakatDashboardController::class, 'index'])->name('dashboard');
        Route::get('/data-responden', [DataRespondenController::class, 'index'])->name('data-responden');
        Route::get('/pilih-instansi', [PilihInstansiController::class, 'index'])->name('pilih-instansi');
        Route::get('/survei', [SurveiController::class, 'index'])->name('survei');
        Route::get('/kritik-saran', [KritikSaranController::class, 'index'])->name('kritik-saran');
    });

/*
|--------------------------------------------------------------------------
| SUPER ADMIN (PROTECTED)
|--------------------------------------------------------------------------
| Jika middleware role belum siap, sementara pakai: ->middleware(['auth'])
*/
Route::prefix('super-admin')
    ->as('superadmin.')
    ->middleware(['auth', 'role:super_admin'])
    ->group(function () {
        Route::get('/dashboard', [SuperDashboardController::class, 'index'])->name('dashboard');
        Route::get('/instansi', [InstansiController::class, 'index'])->name('instansi');
        Route::get('/pertanyaan', [PertanyaanController::class, 'index'])->name('pertanyaan');
        Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna');
    });

/*
|--------------------------------------------------------------------------
| ADMIN INSTANSI (PROTECTED)
|--------------------------------------------------------------------------
| Jika middleware role belum siap, sementara pakai: ->middleware(['auth'])
*/
Route::prefix('admin-instansi')
    ->as('admin-instansi.')
    ->middleware(['auth', 'role:admin_instansi'])
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/penerima', [PenerimaController::class, 'index'])->name('penerima');
        Route::post('/penerima', [PenerimaController::class, 'store'])->name('penerima.store');

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');

        // kalau ini memang view khusus, biarkan; kalau tidak dipakai boleh hapus
        Route::view('/kritik-saran', 'admin-instansi.dashboard')->name('kritik');
    });

/*
|--------------------------------------------------------------------------
| API
|--------------------------------------------------------------------------
*/
Route::get('/api/dashboard', [DashboardController::class, 'index']);

Route::post('/api/responden', [RespondenController::class, 'store']);
