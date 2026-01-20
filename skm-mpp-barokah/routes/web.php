<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AdminInstansi\DashboardController;
use App\Http\Controllers\AdminInstansi\PenerimaController;
use App\Http\Controllers\AdminInstansi\LaporanController;

Route::get('/', function () {
    return view('masyarakat.dashboard');
})->name('masyarakat.dashboard');

Route::get('/data-responden', function () {
    return view('masyarakat.data-responden');
})->name('masyarakat.data-responden');

Route::get('/pilih-instansi', function () {
    return view('masyarakat.pilih-instansi');
})->name('masyarakat.pilih-instansi');

Route::get('/survei', function () {
    return view('masyarakat.survei');
})->name('masyarakat.survei');

Route::get('/kritik-saran', function () {
    return view('masyarakat.kritik-saran');
})->name('masyarakat.kritik-saran');

Route::prefix('super-admin')->name('superadmin.')->group(function () {
    Route::get('/dashboard', fn () => view('super-admin.dashboard'))->name('dashboard');
    Route::get('/instansi', fn () => view('super-admin.instansi'))->name('instansi');
    Route::get('/pertanyaan', fn () => view('super-admin.pertanyaan'))->name('pertanyaan');
    Route::get('/pengguna', fn () => view('super-admin.pengguna'))->name('pengguna');
});

Route::prefix('admin-instansi')->name('admin-instansi.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/penerima', [PenerimaController::class, 'index'])->name('penerima');
    Route::post('/penerima', [PenerimaController::class, 'store'])->name('penerima.store');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');

    Route::view('/kritik-saran', 'admin-instansi.dashboard')->name('kritik');
});