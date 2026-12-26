<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', [AuthController::class, 'landing'])->name('landing');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Placeholder sementara (nanti diganti oleh Mutiara, Hanif, dan Nadia di branch masing-masing)
Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    Route::get('/katalog', fn() => 'Halaman Katalog (Hanif)')->name('catalog.index');
    Route::get('/lapor-kehilangan', fn() => 'Form Lapor Kehilangan (Mutiara)')->name('lost.create');
    Route::get('/pengumuman', fn() => 'Halaman Pengumuman (Mutiara)')->name('announcements.index');
    Route::get('/riwayat', fn() => 'Halaman Riwayat (Mutiara)')->name('history.index');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', fn() => 'Dashboard Admin (Nadia)')->name('dashboard');
    Route::get('/temuan', fn() => 'Katalog Temuan (Hanif)')->name('items.index');
    Route::get('/temuan/create', fn() => 'Input Temuan (Hanif)')->name('items.create');
    Route::get('/pengumuman', fn() => 'Kelola Pengumuman (Hanif)')->name('announcements.index');
    Route::get('/kategori', fn() => 'Kelola Kategori (Nadia)')->name('categories.index');
});
