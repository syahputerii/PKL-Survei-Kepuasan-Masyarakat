<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Masyarakat\DashboardController;
use App\Http\Controllers\Api\Masyarakat\RespondenController;
use App\Http\Controllers\Api\Masyarakat\InstansiController;
use App\Http\Controllers\Api\Masyarakat\PertanyaanController;
use App\Http\Controllers\Api\Masyarakat\LayananController;
use App\Http\Controllers\Api\Masyarakat\SurveiController;

Route::get('/dashboard', [DashboardController::class, 'index']);
Route::post('/responden', [RespondenController::class, 'store']);
Route::get('/instansi', [InstansiController::class, 'index']);
Route::get('/pertanyaan', [PertanyaanController::class, 'index']);
Route::get('/layanan/{id_instansi}', [LayananController::class, 'byInstansi']);
Route::post('/survei/submit', [SurveiController::class, 'submit']);