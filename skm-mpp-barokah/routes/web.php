<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\DashboardController;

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
    Route::get('/dashboard', fn () => view('admin-instansi.dashboard'))->name('dashboard');

    // ganti nama route-nya biar cocok dengan Blade
    Route::get('/penerima', fn () => view('admin-instansi.penerima'))->name('recipients.index');
    Route::get('/laporan', fn () => view('admin-instansi.laporan'))->name('reports.index');
});

Route::get('/api/dashboard', [DashboardController::class, 'index']);

