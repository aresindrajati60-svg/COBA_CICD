<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DestinasiController;
use App\Http\Controllers\RekomendasiController;
use App\Http\Controllers\UserController;

// ==========================
// ROOT
// ==========================
Route::get('/', fn() => redirect()->route('login'));


// ==========================
// AUTH
// ==========================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ==========================
// ROUTE UNTUK ADMIN & SUPERADMIN
// ==========================
Route::middleware(['auth', 'role:admin,superadmin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // 🔥 shared (biar tidak dobel & tidak bentrok)
    Route::get('/transaksi', [DashboardController::class, 'transaksi'])->name('transaksi.index');
    Route::resource('destinasi', DestinasiController::class);
});


// ==========================
// KHUSUS ADMIN
// ==========================
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/pengaturan', [DashboardController::class, 'adminPengaturan'])->name('admin.pengaturan');
});
Route::post('/admin/pengaturan/update', [DashboardController::class, 'updateProfile'])
    ->name('admin.updateProfile');
Route::post('/admin/pengaturan/password', [DashboardController::class, 'updatePassword'])
    ->name('admin.updatePassword');


// ==========================
// KHUSUS SUPERADMIN
// ==========================
Route::middleware(['auth', 'role:superadmin'])->group(function () {

    Route::get('/superadmin/pengaturan', [DashboardController::class, 'superadminPengaturan'])->name('superadmin.pengaturan');

    Route::resource('users', UserController::class)->except(['show']);
    Route::resource('rekomendasi', RekomendasiController::class);
});