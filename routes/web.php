<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DestinasiController;
use App\Http\Controllers\RekomendasiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TransaksiController;

/*
|--------------------------------------------------------------------------
| ROOT
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return redirect()->route('login');
});

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| ADMIN AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:admin'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    Route::get('/pengaturan', [DashboardController::class, 'pengaturan'])
        ->name('pengaturan');

    Route::resource('destinasi', DestinasiController::class);

    Route::resource('rekomendasi', RekomendasiController::class);

    Route::get('/transaksi', [TransaksiController::class, 'index'])
        ->name('transaksi.index');
});


/*
|--------------------------------------------------------------------------
| SUPER ADMIN AREA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:superadmin'])->group(function () {

    Route::get('/super-dashboard', [DashboardController::class, 'index'])
        ->name('super.dashboard');

    Route::get('/akun', [UserController::class, 'index'])->name('akun');

    Route::resource('users', UserController::class)->except(['show']);
});