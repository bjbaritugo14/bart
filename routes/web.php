<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Dashboard routes
Route::prefix('dashboard')->name('dashboard')->group(function () {
    Route::get('/', [DashboardController::class, 'index']);
    Route::get('/profile/{id}', [DashboardController::class, 'profile'])->name('.profile');
});

// FlutterFlow webhook endpoint (accessible via ngrok)
Route::post('/api/webhook/flutterflow', [DashboardController::class, 'webhook'])
    ->name('webhook.flutterflow');
