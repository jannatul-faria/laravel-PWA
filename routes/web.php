<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PwaController;
use App\Http\Controllers\SettingController;

Route::get('/', function () {
    return view('welcome');
});
// Public PWA endpoints
Route::get('/manifest.json', [PwaController::class, 'manifest']);
Route::get('/service-worker.js', [PwaController::class, 'serviceWorker']);


// Admin UI (protect with auth/middleware in real apps)
Route::get('/', [SettingController::class, 'edit'])->name('pwa.edit');
// Route::post('/admin/pwa', [SettingController::class, 'update'])->name('pwa.update');
Route::put('/pwa', [SettingController::class, 'update'])->name('pwa.update');


