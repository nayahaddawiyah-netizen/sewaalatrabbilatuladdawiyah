<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CONTROLLER
|--------------------------------------------------------------------------
*/
use App\Http\Controllers\Landing\LandingController;
use App\Http\Controllers\Auth\UserAuthController;
use App\Http\Controllers\Auth\PenyewaAuthController;

/*
|--------------------------------------------------------------------------
| LOGIN DEFAULT (ARAHKAN KE USER LOGIN)
|--------------------------------------------------------------------------
*/

Route::get('/login', [UserAuthController::class, 'login'])->name('login');

/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
Route::prefix('auth')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | USER (ADMIN & PETUGAS)
    |--------------------------------------------------------------------------
    */
    Route::prefix('user')->name('auth.user.')->group(function () {
        Route::get('/login', [UserAuthController::class, 'login'])->name('login');
        Route::post('/login', [UserAuthController::class, 'prosesLogin'])->name('proses');
        Route::get('/logout', [UserAuthController::class, 'logout'])->name('logout');
    });

    /*
    |--------------------------------------------------------------------------
    | PENYEWA
    |--------------------------------------------------------------------------
    */
    Route::prefix('penyewa')->name('auth.penyewa.')->group(function () {
        Route::get('/login', [PenyewaAuthController::class, 'login'])->name('login');
        Route::post('/login', [PenyewaAuthController::class, 'prosesLogin'])->name('proses');
        Route::get('/register', [PenyewaAuthController::class, 'register'])->name('register');
        Route::post('/register', [PenyewaAuthController::class, 'storeRegister'])->name('store');
    });
});

/*
|--------------------------------------------------------------------------
| LANDING (TAMU)
|--------------------------------------------------------------------------
*/
Route::controller(LandingController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/detailartikel/{id}', 'detailArtikel')->name('detailartikel');
    Route::get('/daftarkategori', 'daftarKategori')->name('daftarkategori');
    Route::get('/kategori/{id}', 'kategori')->name('kategori');
    Route::get('/tag/{tag}', 'tag')->name('tag');
    Route::get('/tentang', 'tentang')->name('tentang');
    Route::get('/kontak', 'kontak')->name('kontak');
    Route::get('/daftarisi', 'daftarIsi')->name('daftarisi');
});

/*
|--------------------------------------------------------------------------
| ZONA USER (ADMIN & PETUGAS)
|--------------------------------------------------------------------------
*/
Route::prefix('user')->middleware(['web'])->group(function () {

    /* DASHBOARD */
    Route::prefix('dashboard')->group(function () {
        Route::get('/admin', fn() => view('user.dashboard.dashboardadmin'))->name('dashboard.admin');
        Route::get('/petugas', fn() => view('user.dashboard.dashboardpetugas'))->name('dashboard.petugas');
    });

    /* MASTER USER */
    Route::prefix('master-user')->name('user.')->group(function () {
        Route::get('/', [\App\Http\Controllers\Master\UserController::class, 'index'])->name('index');
        Route::get('/create', [\App\Http\Controllers\Master\UserController::class, 'create'])->name('create');
        Route::post('/store', [\App\Http\Controllers\Master\UserController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [\App\Http\Controllers\Master\UserController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [\App\Http\Controllers\Master\UserController::class, 'update'])->name('update');
        Route::get('/show/{id}', [\App\Http\Controllers\Master\UserController::class, 'show'])->name('show');
        Route::delete('/delete/{id}', [\App\Http\Controllers\Master\UserController::class, 'destroy'])->name('delete');
    });
});

/*
|--------------------------------------------------------------------------
| ZONA PENYEWA
|--------------------------------------------------------------------------
*/
Route::prefix('zona-penyewa')->group(function () {

    Route::get('/dashboard', function () {
        return view('zonaPenyewa.dashboard.penyewa');
    })->name('zonaPenyewa.dashboard');
});

//profile penyewa
Route::get('/profil-penyewa', function () {
    return view('zonaPenyewa.profil.index');
})->name('penyewa.profil');

/*
|--------------------------------------------------------------------------
| LOGOUT PENYEWA (GLOBAL - WAJIB DI LUAR GROUP)
|--------------------------------------------------------------------------
*/
Route::post('/logout-penyewa', [PenyewaAuthController::class, 'logout'])
    ->name('penyewa.logout');