<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('public.dashboard');
})->name('public.dashboard');

Route::get('/data-responden', function () {
    return view('public.data-responden');
})->name('public.data-responden');

Route::get('/pilih-instansi', function () {
    return view('public.pilih-instansi');
})->name('public.pilih-instansi');

Route::get('/survei', function () {
    return view('public.survei');
})->name('public.survei');

Route::get('/kritik-saran', function () {
    return view('public.kritik-saran');
})->name('public.kritik-saran');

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
