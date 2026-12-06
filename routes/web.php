<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PerpusAuthController;
use App\Http\Controllers\MataKuliahController;
use App\Http\Controllers\LaboratoriumController;
use App\Http\Controllers\NilaiAkademikController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/register', [AuthController::class, 'tampilRegister']);
Route::post('/register', [AuthController::class, 'prosesRegister']);
Route::get('/login', [AuthController::class, 'tampilLogin'])->name('login');
Route::post('/login', [AuthController::class, 'prosesLogin']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/panel-admin', function () {
        return "<h1>Panel Ruang Server Admin</h1><p>Halo Admin! Kamu memiliki hak akses penuh di halaman ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:admin');

    Route::get('/krs-mahasiswa', function () {
        return "<h1>Halaman Pengisian KRS Mahasiswa</h1><p>Silakan pilih mata kuliah sesuai peminatan kamu semester ini.</p><a href='/dashboard'>Kembali ke Dashboard</a>";
    })->middleware('role:mahasiswa');
});

Route::prefix('perpus')->group(function () {
    Route::get('/register', [PerpusAuthController::class, 'showRegister'])->name('perpus.register');
    Route::post('/register', [PerpusAuthController::class, 'register']);
    Route::get('/login', [PerpusAuthController::class, 'showLogin'])->name('perpus.login');
    Route::post('/login', [PerpusAuthController::class, 'login']);

    Route::middleware('auth')->group(function () {
        Route::get('/dashboard', [PerpusAuthController::class, 'dashboard']);
        Route::post('/logout', [PerpusAuthController::class, 'logout'])->name('perpus.logout');

        Route::get('/kelola-buku', [PerpusAuthController::class, 'kelolaBuku'])->middleware('role:pustakawan');
        Route::post('/tambah-buku', [PerpusAuthController::class, 'tambahBuku'])->middleware('role:pustakawan');
        Route::delete('/hapus-buku/{id}', [PerpusAuthController::class, 'hapusBuku'])->middleware('role:pustakawan');

        Route::get('/pinjam-buku', [PerpusAuthController::class, 'pinjamBuku'])->middleware('role:siswa');
    });
});

Route::prefix('matakuliah')->group(function () {
    Route::get('/', [MataKuliahController::class, 'index']);
    Route::get('/hitung-rata-rata', [MataKuliahController::class, 'hitungRataRataSks']);
    Route::get('/{kode}', [MataKuliahController::class, 'detail']);
});

Route::prefix('laboratorium')->group(function () {
    Route::get('/', [LaboratoriumController::class, 'index']);
    Route::get('/detail/{kode}', [LaboratoriumController::class, 'detail']);
    Route::get('/cek-stok/{kode}', [LaboratoriumController::class, 'cekStokPc']);
    Route::get('/status/{status}', [LaboratoriumController::class, 'statusLab']);
});

Route::prefix('uji-nilai')->group(function () {
    Route::get('/', [NilaiAkademikController::class, 'index']);
    Route::get('/hitung/{nim}', [NilaiAkademikController::class, 'hitungIp']);
});

Route::get('/client-mahasiswa', function () {
    return view('client_mahasiswa');
});

Route::get('/perpus/katalog-api', function () {
    return view('perpus_katalog_api');
});

use App\Http\Controllers\LaporanController;

Route::prefix('laporan')->group(function () {
    Route::get('/', [LaporanController::class, 'index']);
    Route::get('/pdf', [LaporanController::class, 'exportPdf']);
    Route::get('/excel', [LaporanController::class, 'exportExcel']);
}); 