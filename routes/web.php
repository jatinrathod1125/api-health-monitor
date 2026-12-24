<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MonitorController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('monitors', MonitorController::class);

// Check now button (AJAX)
Route::post('monitors/{monitor}/check', [MonitorController::class, 'checkNow'])
    ->name('monitors.check');
