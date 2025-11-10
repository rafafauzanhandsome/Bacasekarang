<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\SavebookController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 1️⃣ Halaman utama (bisa diakses tanpa login)
Route::get('/', [SiswaController::class, 'index'])->name('home');
Route::get('/buku/{id}', [SiswaController::class, 'show'])->name('show');


// 2️⃣ Grup ADMIN (harus login & role admin)
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD buku
    Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');
    Route::get('/buku/create', [BukuController::class, 'create'])->name('buku.create');
    Route::post('/buku/store', [BukuController::class, 'store'])->name('buku.store');
    Route::get('/buku/edit/{buku}', [BukuController::class, 'edit'])->name('buku.edit');
    Route::put('/buku/update/{buku}', [BukuController::class, 'update'])->name('buku.update');
    Route::delete('/buku/destroy/{buku}', [BukuController::class, 'destroy'])->name('buku.destroy');
});


// 3️⃣ Grup SISWA (harus login)
Route::middleware('auth')->group(function () {

    // dashboard siswa
    Route::get('/dashboard', [SiswaController::class, 'index'])->name('dashboard');

    // profile user
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // savebook fitur (favorit buku)
    Route::get('/savebook', [SavebookController::class, 'index'])->name('savebook.index');
    Route::post('/savebook/{id}', [SavebookController::class, 'store'])->name('savebook.store');
    Route::delete('/savebook/{id}', [SavebookController::class, 'destroy'])->name('savebook.destroy');
});


// 4️⃣ Auth (login, register, logout bawaan Breeze)
require __DIR__.'/auth.php';
