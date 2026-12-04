<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\JalurEvakuasiController;
use App\Http\Controllers\Admin\TitikEvakuasiController;
use App\Http\Controllers\Admin\TitikKumpulController;
use App\Http\Controllers\Admin\ZonaBahayaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PetaController;
use Illuminate\Support\Facades\Route;


Route::get('/', fn () => view('welcome', ['adminMode' => false]))->name('beranda');
Route::get('/peta', [PetaController::class, 'index'])->name('peta');
Route::get('/panduan', fn () => view('panduan'))->name('panduan');
Route::get('/data-evakuasi', [TitikEvakuasiController::class, 'publicIndex'])->name('data-evakuasi');


Route::prefix('admin')->name('admin.')->group(function () {

    
    Route::get('/', fn () => view('welcome', ['adminMode' => true]))->name('beranda');

    
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login'])
            ->middleware('throttle:5,1')
            ->name('login.submit');
    });

    
    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('titik-evakuasi', TitikEvakuasiController::class)
            ->except(['show'])
            ->names('titik')
            ->parameters(['titik-evakuasi' => 'titik']);

        
        Route::resource('titik-kumpul', TitikKumpulController::class)
            ->only(['edit', 'update', 'destroy'])
            ->names('kumpul')
            ->parameters(['titik-kumpul' => 'kumpul']);

        Route::resource('jalur-evakuasi', JalurEvakuasiController::class)
            ->except(['show'])
            ->names('jalur')
            ->parameters(['jalur-evakuasi' => 'jalur']);

        Route::resource('zona-bahaya', ZonaBahayaController::class)
            ->except(['show'])
            ->names('zona')
            ->parameters(['zona-bahaya' => 'zona']);
    });
});