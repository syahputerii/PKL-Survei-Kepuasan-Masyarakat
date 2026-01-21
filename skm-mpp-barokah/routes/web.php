<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Masyarakat\DashboardController;
use App\Http\Controllers\Api\Masyarakat\RespondenController;

use App\Http\Controllers\AdminInstansi\AdminDashboardController;
use App\Http\Controllers\AdminInstansi\PenerimaController;
use App\Http\Controllers\AdminInstansi\LaporanController;

use App\Http\Controllers\SuperAdmin\SuperDashboardController;
use App\Http\Controllers\SuperAdmin\InstansiController;
use App\Http\Controllers\SuperAdmin\PertanyaanController;
use App\Http\Controllers\SuperAdmin\PenggunaController;

use App\Http\Controllers\Masyarakat\MasyarakatDashboardController;
use App\Http\Controllers\Masyarakat\DataRespondenController;
use App\Http\Controllers\Masyarakat\PilihInstansiController;
use App\Http\Controllers\Masyarakat\SurveiController;
use App\Http\Controllers\Masyarakat\KritikSaranController;

Route::prefix('')
    ->name('masyarakat.')
    ->group(function () {
        Route::get('/', [MasyarakatDashboardController::class, 'index'])->name('dashboard');
        Route::get('/data-responden', [DataRespondenController::class, 'index'])->name('data-responden');
        Route::get('/pilih-instansi', [PilihInstansiController::class, 'index'])->name('pilih-instansi');
        Route::get('/survei', [SurveiController::class, 'index'])->name('survei');
        Route::get('/kritik-saran', [KritikSaranController::class, 'index'])->name('kritik-saran');
    });

Route::prefix('super-admin')
    ->name('superadmin.')
    //->middleware(['auth']) // nanti bisa ditambah role:superadmin kalau sudah ada
    ->group(function () {
        Route::get('/dashboard', [SuperDashboardController::class, 'index'])->name('dashboard');
        Route::get('/instansi', [InstansiController::class, 'index'])->name('instansi');
        Route::get('/pertanyaan', [PertanyaanController::class, 'index'])->name('pertanyaan');
        Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna');
    });

Route::prefix('admin-instansi')
    ->name('admin-instansi.')
    // ->middleware(['auth']) // kalau admin-instansi juga wajib login, aktifkan ini
    ->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/penerima', [PenerimaController::class, 'index'])->name('penerima');
        Route::post('/penerima', [PenerimaController::class, 'store'])->name('penerima.store');

        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');

        Route::view('/kritik-saran', 'admin-instansi.dashboard')->name('kritik');
    });
    
Route::get('/api/dashboard', [DashboardController::class, 'index']);

Route::post('/api/responden', [RespondenController::class, 'store']);

