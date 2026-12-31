<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminItemController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\LostReportController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminReportController;
use App\Http\Controllers\AdminClaimController;


Route::get('/', [AuthController::class, 'landing'])->name('landing');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'role:mahasiswa'])->group(function () {
    // Bagian Hanif (Katalog & Ajukan Klaim)
    Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
    Route::get('/katalog/{item}', [CatalogController::class, 'show'])->name('catalog.show');
    Route::post('/katalog/{item}/klaim', [ClaimController::class, 'store'])->name('claims.store');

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
    // Bagian Nadia (Dashboard, Kategori & Ekspor PDF)
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/klaim/{claim}/bukti-pdf', [AdminDashboardController::class, 'exportClaimPdf'])->name('claims.pdf');

    Route::get('/kategori', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/kategori', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/kategori/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/kategori/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Bagian Hanif (Katalog & Input Temuan, CRUD Pengumuman)
    Route::get('/temuan', [AdminItemController::class, 'index'])->name('items.index');
    Route::get('/temuan/create', [AdminItemController::class, 'create'])->name('items.create');
    Route::post('/temuan', [AdminItemController::class, 'store'])->name('items.store');
    Route::patch('/temuan/{item}/status', [AdminItemController::class, 'updateStatus'])->name('items.updateStatus');
    Route::delete('/temuan/{item}', [AdminItemController::class, 'destroy'])->name('items.destroy');

    Route::resource('pengumuman', AnnouncementController::class)
        ->parameters(['pengumuman' => 'announcement'])
        ->names('announcements')
        ->except(['show']);

    // Halaman Semua Laporan Barang (Admin)
    Route::get('/semua-laporan', [AdminReportController::class, 'index'])->name('reports.index');
    Route::patch('/semua-laporan/{item}/status', [AdminReportController::class, 'updateStatus'])->name('reports.updateStatus');
    Route::delete('/semua-laporan/{item}', [AdminReportController::class, 'destroy'])->name('reports.destroy');
    // Halaman Peninjauan Klaim (Admin)
    Route::get('/klaim', [AdminClaimController::class, 'index'])->name('claims.index');
    Route::get('/klaim/{claim}', [AdminClaimController::class, 'show'])->name('claims.show');
    Route::post('/klaim/{claim}/approve', [AdminClaimController::class, 'approve'])->name('claims.approve');
    Route::post('/klaim/{claim}/reject', [AdminClaimController::class, 'reject'])->name('claims.reject');

});
