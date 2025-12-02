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