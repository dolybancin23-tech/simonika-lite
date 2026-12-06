<?php

use App\Http\Controllers\Auth\LoginRegisterController;
use App\Http\Controllers\GoogleController;
use App\Http\Controllers\LurahController;
use App\Http\Controllers\PamongController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::controller(LoginRegisterController::class)->group(function() {
    Route::get('/register', 'register')->name('register');
    Route::post('/store', 'store')->name('store');
    Route::get('/login', 'login')->name('login');
    Route::post('/authenticate', 'authenticate')->name('authenticate');
    Route::get('/dashboard', 'dashboard')->name('dashboard');
    Route::post('/logout', 'logout')->name('logout');
});

Route::middleware('guest')->group(function () {
    Route::get('/auth/google', [GoogleController::class, 'redirect'])->name('google.redirect');
    Route::get('/auth/google/callback', [GoogleController::class, 'callback'])->name('google.callback');
});

Route::middleware(['auth', 'role:pamong'])->prefix('pamong')->name('pamong.')->group(function() {
    Route::get('/dashboard', [PamongController::class, 'index'])->name('dashboard');
    Route::post('/presensi', [PamongController::class, 'storePresensi'])->name('presensi.store');
    Route::post('/presensi/keluar', [PamongController::class, 'presensiKeluar'])->name('presensi.keluar');
    Route::post('/kinerja', [PamongController::class, 'storeKinerja'])->name('kinerja.store');
    Route::get('/galeri', [PamongController::class, 'galeriIndex'])->name('galeri.index');
    Route::get('/galeri/{slug}', [PamongController::class, 'galeriDetail'])->name('galeri.detail');
    Route::put('/galeri/{id}/update', [PamongController::class, 'updateFoto'])->name('galeri.update');
    Route::delete('/galeri/{id}/delete', [PamongController::class, 'deleteFoto'])->name('galeri.delete');
});

Route::middleware(['auth', 'role:lurah'])->prefix('lurah')->name('lurah.')->group(function() {
    Route::get('/dashboard', [LurahController::class, 'index'])->name('dashboard');
    Route::post('/kinerja/{id}/nilai', [LurahController::class, 'nilaiKinerja'])->name('kinerja.nilai');
    Route::delete('/kinerja/{id}', [LurahController::class, 'destroyKinerja'])->name('kinerja.destroy');
    Route::post('/notifications/read-all', [LurahController::class, 'markAllNotificationsRead'])
        ->name('notifications.readAll');
});