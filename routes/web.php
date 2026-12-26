<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\LostReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'landing'])->name('landing');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/katalog', fn() => 'Halaman Katalog (Hanif)')->name('catalog.index');

    // Bagian Mutiara (Laporan Kehilangan, Riwayat, Pengumuman)
    Route::get('/lapor-kehilangan', [LostReportController::class, 'create'])->name('lost.create');
    Route::post('/lapor-kehilangan', [LostReportController::class, 'store'])->name('lost.store');
    Route::get('/lapor-kehilangan/{item}/edit', [LostReportController::class, 'edit'])->name('lost.edit');
    Route::put('/lapor-kehilangan/{item}', [LostReportController::class, 'update'])->name('lost.update');
    Route::delete('/lapor-kehilangan/{item}', [LostReportController::class, 'destroy'])->name('lost.destroy');
    Route::get('/riwayat', [HistoryController::class, 'index'])->name('history.index');
    Route::get('/pengumuman', [HistoryController::class, 'announcements'])->name('announcements.index');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn() => 'Dashboard Admin (Nadia)')->name('dashboard');
    Route::get('/temuan', fn() => 'Katalog Temuan (Hanif)')->name('items.index');
    Route::get('/temuan/create', fn() => 'Input Temuan (Hanif)')->name('items.create');
    Route::get('/pengumuman', fn() => 'Kelola Pengumuman (Hanif)')->name('announcements.index');
    Route::get('/kategori', fn() => 'Kelola Kategori (Nadia)')->name('categories.index');
});
