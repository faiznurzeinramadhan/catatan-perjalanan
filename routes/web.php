<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CatatanController;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return view('welcome');
});

// routes/web.php

// Route untuk User
Route::middleware(['auth', 'verified', 'user_only'])->group(function () {
    Route::get('/dashboard', [CatatanController::class, 'dashboard'])->name('dashboard'); // <-- Rute dashboard baru untuk user
     Route::get('/catatan', [CatatanController::class, 'index'])->name('catatan.index'); // <-- Rute daftar catatan user
    Route::get('catatan/download-pdf', [CatatanController::class, 'downloadPdf'])->name('catatan.download-pdf');
    Route::resource('catatan', CatatanController::class);
});

// Route untuk Admin
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard'); // <-- Rute dashboard admin (statistik)
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    Route::get('/catatan', [AdminController::class, 'catatanIndex'])->name('catatan.index'); // <-- Rute daftar catatan admin
    Route::get('/catatan/download-pdf', [AdminController::class, 'downloadPdf'])->name('catatan.download-pdf');
    Route::patch('/catatan/{catatan}/approve/{status}', [AdminController::class, 'approve'])->name('catatan.approve');
    Route::resource('catatan', CatatanController::class)->except(['create', 'store']);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';