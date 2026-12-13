<?php

use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\PeminjamanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\Siswa\SiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', [KatalogController::class, 'index'])->name('katalog');
Route::get('/buku/{buku}', [KatalogController::class, 'show'])->name('katalog.show');

Route::middleware('guest:web')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('guest:siswa')->group(function () {
    Route::get('/login-siswa', [AuthController::class, 'showSiswaLogin'])->name('login.siswa');
    Route::post('/login-siswa', [AuthController::class, 'siswaLogin'])->name('login.siswa.post');
    Route::get('/register-siswa', [AuthController::class, 'showSiswaRegister'])->name('register.siswa');
    Route::post('/register-siswa', [AuthController::class, 'siswaRegister'])->name('register.siswa.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:web')->name('logout');
Route::post('/logout-siswa', [AuthController::class, 'siswaLogout'])->middleware('auth:siswa')->name('logout.siswa');

Route::prefix('admin')->middleware('auth:web')->name('admin.')->group(function () {
    Route::get('/', fn () => redirect()->route('admin.peminjaman.index'));

    Route::resource('kategori', KategoriController::class)->except(['show']);
    Route::resource('buku', BukuController::class);
    Route::resource('anggota', AnggotaController::class)->except(['show']);

    Route::get('peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
    Route::post('peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
    Route::get('laporan', [PeminjamanController::class, 'laporan'])->name('laporan');
    Route::patch('peminjaman/{peminjaman}/kembali', [PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembali');
    Route::patch('peminjaman/{peminjaman}/verifikasi', [PeminjamanController::class, 'verifikasi'])->name('peminjaman.verifikasi');
    Route::patch('peminjaman/{peminjaman}/perpanjang', [PeminjamanController::class, 'perpanjang'])->name('peminjaman.perpanjang');
});

Route::prefix('siswa')->middleware('auth:siswa')->name('siswa.')->group(function () {
    Route::get('/', [SiswaController::class, 'dashboard'])->name('dashboard');
    Route::get('riwayat', [SiswaController::class, 'riwayat'])->name('riwayat');
    Route::get('pinjam', [SiswaController::class, 'create'])->name('pinjam');
    Route::post('pinjam', [SiswaController::class, 'store'])->name('pinjam.store');
    Route::patch('peminjaman/{peminjaman}/kembali', [SiswaController::class, 'ajukanKembali'])->name('kembali.ajukan');
    Route::patch('peminjaman/{peminjaman}/batal', [SiswaController::class, 'batalkanPengajuan'])->name('kembali.batal');
});
