<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;

/*
|--------------------------------------------------------------------------
| Web Routes — SiPustaka
|--------------------------------------------------------------------------
*/

// ── Beranda ──────────────────────────────────────────────────────────────
Route::get('/', function () {
    return redirect()->route('anggota.index');
});

// ════════════════════════════════════════════════════════════════════════
//  TUGAS 1: Routes Anggota (closure-based)
// ════════════════════════════════════════════════════════════════════════

$anggota_list = [
    [
        'id'      => 1,
        'kode'    => 'AGT-001',
        'nama'    => 'Budi Santoso',
        'email'   => 'budi@email.com',
        'telepon' => '081234567890',
        'alamat'  => 'Jakarta Selatan',
        'status'  => 'Aktif',
    ],
    [
        'id'      => 2,
        'kode'    => 'AGT-002',
        'nama'    => 'Siti Rahayu',
        'email'   => 'siti@email.com',
        'telepon' => '082345678901',
        'alamat'  => 'Bandung',
        'status'  => 'Aktif',
    ],
    [
        'id'      => 3,
        'kode'    => 'AGT-003',
        'nama'    => 'Ahmad Fauzi',
        'email'   => 'ahmad@email.com',
        'telepon' => '083456789012',
        'alamat'  => 'Surabaya',
        'status'  => 'Non-Aktif',
    ],
    [
        'id'      => 4,
        'kode'    => 'AGT-004',
        'nama'    => 'Dewi Lestari',
        'email'   => 'dewi@email.com',
        'telepon' => '084567890123',
        'alamat'  => 'Yogyakarta',
        'status'  => 'Aktif',
    ],
    [
        'id'      => 5,
        'kode'    => 'AGT-005',
        'nama'    => 'Rizki Pratama',
        'email'   => 'rizki@email.com',
        'telepon' => '085678901234',
        'alamat'  => 'Medan',
        'status'  => 'Aktif',
    ],
    [
        'id'      => 6,
        'kode'    => 'AGT-006',
        'nama'    => 'Rina Marlina',
        'email'   => 'rina@email.com',
        'telepon' => '086789012345',
        'alamat'  => 'Semarang',
        'status'  => 'Non-Aktif',
    ],
    [
        'id'      => 7,
        'kode'    => 'AGT-007',
        'nama'    => 'Hendra Wijaya',
        'email'   => 'hendra@email.com',
        'telepon' => '087890123456',
        'alamat'  => 'Makassar',
        'status'  => 'Aktif',
    ],
];

// Daftar seluruh anggota
Route::get('/anggota', function () use ($anggota_list) {
    return view('anggota.index', compact('anggota_list'));
})->name('anggota.index');

// Detail satu anggota berdasarkan ID
Route::get('/anggota/{id}', function ($id) use ($anggota_list) {
    // Cari anggota berdasarkan ID
    $anggota = collect($anggota_list)->firstWhere('id', (int) $id);

    if (! $anggota) {
        abort(404, "Anggota dengan ID {$id} tidak ditemukan.");
    }

    return view('anggota.show', compact('anggota'));
})->name('anggota.show');


// ════════════════════════════════════════════════════════════════════════
//  TUGAS 2: Routes Kategori (controller-based)
//  PENTING: Route search harus dideklarasikan SEBELUM route show/{id}
//  agar '/kategori/search/...' tidak di-intercept sebagai {id}
// ════════════════════════════════════════════════════════════════════════

Route::get('/kategori',                    [KategoriController::class, 'index'])->name('kategori.index');
Route::get('/kategori/search/{keyword}',   [KategoriController::class, 'search'])->name('kategori.search');
Route::get('/kategori/{id}',               [KategoriController::class, 'show'])->name('kategori.show');
