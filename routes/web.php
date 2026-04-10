<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LogAktivitasController;
use Illuminate\Support\Facades\Route;

// Auth
Route::get('/', fn() => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard')->middleware('auth');

// ===================== ADMIN ROUTES =====================
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {

    // Users
    Route::resource('users', UserController::class)->except(['show']);

    // Kategori
    Route::resource('kategoris', KategoriController::class)->except(['show']);

    // Alat
    Route::resource('alats', AlatController::class);

    // Peminjaman (admin manage)
    Route::get('peminjamans', [PeminjamanController::class, 'index'])->name('peminjamans.index');
    Route::get('peminjamans/{peminjaman}', [PeminjamanController::class, 'show'])->name('peminjamans.show');
    Route::delete('peminjamans/{peminjaman}', [PeminjamanController::class, 'destroy'])->name('peminjamans.destroy');

    // Pengembalian (admin view)
    Route::get('pengembalians', [PengembalianController::class, 'index'])->name('pengembalians.index');
    Route::get('pengembalians/{pengembalian}', [PengembalianController::class, 'show'])->name('pengembalians.show');

    // Log Aktivitas
    Route::get('logs', [LogAktivitasController::class, 'index'])->name('logs.index');
});

// ===================== PETUGAS ROUTES =====================
Route::prefix('petugas')->name('petugas.')->middleware(['auth', 'role:petugas'])->group(function () {

    // Peminjaman - setujui/tolak
    Route::get('peminjamans', [PeminjamanController::class, 'listPetugas'])->name('peminjamans.index');
    Route::get('peminjamans/{peminjaman}', [PeminjamanController::class, 'showPetugas'])->name('peminjamans.show');
    Route::post('peminjamans/{peminjaman}/setujui', [PeminjamanController::class, 'setujui'])->name('peminjamans.setujui');
    Route::post('peminjamans/{peminjaman}/tolak', [PeminjamanController::class, 'tolak'])->name('peminjamans.tolak');

    // Pengembalian
    Route::get('pengembalians', [PengembalianController::class, 'listPetugas'])->name('pengembalians.index');
    Route::get('pengembalians/{peminjaman}/create', [PengembalianController::class, 'create'])->name('pengembalians.create');
    Route::post('pengembalians/{peminjaman}', [PengembalianController::class, 'store'])->name('pengembalians.store');

    // Laporan
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
});

// ===================== PEMINJAM ROUTES =====================
Route::prefix('peminjam')->name('peminjam.')->middleware(['auth', 'role:peminjam'])->group(function () {

    // Lihat daftar alat
    Route::get('alat', [AlatController::class, 'daftarAlat'])->name('alat.index');

    // Peminjaman
    Route::get('peminjaman', [PeminjamanController::class, 'riwayat'])->name('peminjaman.index');
    Route::get('peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('peminjaman/{peminjaman}', [PeminjamanController::class, 'showPeminjam'])->name('peminjaman.show');

    // Pengembalian (info saja)
    Route::get('pengembalian/{peminjaman}', [PengembalianController::class, 'createPeminjam'])->name('pengembalian.create');
});

// AJAX
Route::post('/hitung-denda', [PengembalianController::class, 'hitungDendaAjax'])->name('hitung.denda')->middleware('auth');
