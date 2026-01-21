<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Masyarakat\DashboardController;
use App\Http\Controllers\Api\Masyarakat\RespondenController;

Route::get('/dashboard', [DashboardController::class, 'index']);
Route::post('/responden', [RespondenController::class, 'store']);
