<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return view('home');
})->name('home');

// =========================
// DASHBOARD
// =========================
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

// =========================
// ANGGOTA
// =========================
Route::resource('anggota', AnggotaController::class);

// =========================
// BUKU - CUSTOM ROUTES
// =========================
Route::get('/buku/search', [BukuController::class, 'search'])
    ->name('buku.search');

Route::get('/buku/kategori/{kategori}', [BukuController::class, 'filterKategori'])
    ->name('buku.kategori');

Route::post('/buku/bulk-delete', [BukuController::class, 'bulkDelete'])
    ->name('buku.bulk-delete');

Route::get('/buku/export', [BukuController::class, 'export'])
    ->name('buku.export');

// =========================
// BUKU RESOURCE ROUTES
// =========================
Route::resource('buku', BukuController::class);