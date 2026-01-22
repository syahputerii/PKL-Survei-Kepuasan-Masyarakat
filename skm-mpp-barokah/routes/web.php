<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Masyarakat\MasyarakatDashboardController;
use App\Http\Controllers\Masyarakat\DataRespondenController;
use App\Http\Controllers\Masyarakat\PilihInstansiController;
use App\Http\Controllers\Masyarakat\SurveiController;
use App\Http\Controllers\Masyarakat\KritikSaranController;

use App\Http\Controllers\AdminInstansi\AdminDashboardController;
use App\Http\Controllers\AdminInstansi\PenerimaController;
use App\Http\Controllers\AdminInstansi\LaporanController;
use App\Http\Controllers\SuperAdmin\SuperDashboardController;
use App\Http\Controllers\SuperAdmin\InstansiController;
use App\Http\Controllers\SuperAdmin\PertanyaanController;
use App\Http\Controllers\SuperAdmin\PenggunaController;

use App\Http\Controllers\DummyLoginController;

/*
|--------------------------------------------------------------------------
| AUTH ROUTES (DUMMY LOGIN)
|--------------------------------------------------------------------------
| Login masih menggunakan data dummy
| Auth & role middleware BELUM AKTIF
*/
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [DummyLoginController::class, 'login'])
    ->name('login.perform');

Route::get('/logout', function () {
    return redirect()->route('login');
})->name('logout');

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
| SUPER ADMIN (DUMMY MODE)
|--------------------------------------------------------------------------
| middleware auth & role DINONAKTIFKAN sementara
*/
Route::prefix('super-admin')
    ->as('superadmin.')
    // ->middleware(['auth', 'role:super_admin']) // AKTIFKAN SAAT LOGIN ASLI
    ->group(function () {
        Route::get('/dashboard', [SuperDashboardController::class, 'index'])->name('dashboard');
        Route::get('/instansi', [InstansiController::class, 'index'])->name('instansi');
        Route::get('/pertanyaan', [PertanyaanController::class, 'index'])->name('pertanyaan');
        Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna');
    });

/*
|--------------------------------------------------------------------------
| ADMIN INSTANSI (DUMMY MODE)
|--------------------------------------------------------------------------
| middleware auth & role DINONAKTIFKAN sementara
*/
Route::prefix('admin-instansi')
    ->as('admin-instansi.')
    // ->middleware(['auth', 'role:admin_instansi']) // AKTIFKAN SAAT LOGIN ASLI
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/penerima', [PenerimaController::class, 'index'])->name('penerima');
        Route::post('/penerima', [PenerimaController::class, 'store'])->name('penerima.store');

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');

        Route::view('/kritik-saran', 'admin-instansi.dashboard')->name('kritik');
    });