<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MahasiswaController;

Route::get('/', fn () => redirect()->route('login'));
Route::get('/login', [UserController::class, 'index'])->name('login');
Route::post('/login', [UserController::class, 'prosesLogin'])->name('login.proses');
Route::post('/logout', [UserController::class, 'logout'])->name('logout')->middleware('auth');
Route::get('/profil', [UserController::class, 'profil'])->name('akun.profil')->middleware('auth');
Route::put('/profil', [UserController::class, 'updateProfil'])->name('akun.profil.update')->middleware('auth');
Route::get('/berkas/{id}', [UserController::class, 'lihatBerkas'])->name('berkas.lihat')->middleware('auth');
Route::get('/pengajuan/{id}/sertifikat', [UserController::class, 'lihatSertifikat'])->name('sertifikat.show')->middleware('auth');
Route::get('/guest', [AdminController::class, 'guest'])->name('guest.dashboard');

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');
    Route::get('/pengajuan', [AdminController::class, 'pengajuan'])->name('pengajuan');
    Route::get('/riwayat', [AdminController::class, 'riwayat'])->name('riwayat');
    Route::post('/pengajuan', [AdminController::class, 'storePengajuan'])->name('pengajuan.store');
    Route::patch('/pengajuan/{id}', [AdminController::class, 'updatePengajuan'])->name('pengajuan.update');
    Route::delete('/pengajuan/{id}', [AdminController::class, 'deletePengajuan'])->name('pengajuan.delete');

    Route::post('/pengajuan/{id}/verifikasi', [AdminController::class, 'storeVerifikasi'])->name('verifikasi.store');
    Route::put('/verifikasi/{id}', [AdminController::class, 'updateVerifikasi'])->name('verifikasi.update');
    Route::delete('/verifikasi/{id}', [AdminController::class, 'deleteVerifikasi'])->name('verifikasi.delete');

    Route::get('/data/{jenis}', [AdminController::class, 'data'])->name('data');
    Route::post('/data/{jenis}', [AdminController::class, 'storeData'])->name('data.store');
    Route::get('/data/{jenis}/{id}/edit', [AdminController::class, 'editData'])->name('data.edit');
    Route::put('/data/{jenis}/{id}', [AdminController::class, 'updateData'])->name('data.update');
    Route::delete('/data/{jenis}/{id}', [AdminController::class, 'deleteData'])->name('data.delete');
});

Route::middleware(['auth', 'role:dosen'])->prefix('dosen')->name('dosen.')->group(function () {
    Route::get('/dashboard', [DosenController::class, 'index'])->name('dashboard');
    Route::get('/mata-kuliah', [DosenController::class, 'mataKuliah'])->name('matakuliah');
    Route::post('/asisten', [DosenController::class, 'storeAsisten'])->name('asisten.store');
    Route::patch('/asisten/{id}', [DosenController::class, 'updateAsisten'])->name('asisten.update');
    Route::delete('/asisten/{id}', [DosenController::class, 'deleteAsisten'])->name('asisten.delete');

    Route::get('/pengajuan', [DosenController::class, 'pengajuan'])->name('pengajuan');
    Route::patch('/pengajuan/{id}', [DosenController::class, 'verifikasi'])->name('pengajuan.verifikasi');
    Route::post('/pengajuan/{id}/verifikasi', [DosenController::class, 'storeVerifikasi'])->name('verifikasi.store');
    Route::put('/verifikasi/{id}', [DosenController::class, 'updateVerifikasi'])->name('verifikasi.update');
    Route::delete('/verifikasi/{id}', [DosenController::class, 'deleteVerifikasi'])->name('verifikasi.delete');
});

Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('/dashboard', [MahasiswaController::class, 'index'])->name('dashboard');
    Route::get('/pengajuan', [MahasiswaController::class, 'create'])->name('pengajuan');
    Route::post('/pengajuan', [MahasiswaController::class, 'store'])->name('pengajuan.store');
    Route::get('/pengajuan/{id}/edit', [MahasiswaController::class, 'edit'])->name('pengajuan.edit');
    Route::put('/pengajuan/{id}', [MahasiswaController::class, 'update'])->name('pengajuan.update');
    Route::delete('/pengajuan/{id}', [MahasiswaController::class, 'destroy'])->name('pengajuan.delete');

    Route::post('/pengajuan/{id}/anggota', [MahasiswaController::class, 'storeAnggota'])->name('anggota.store');
    Route::put('/anggota/{id}', [MahasiswaController::class, 'updateAnggota'])->name('anggota.update');
    Route::delete('/anggota/{id}', [MahasiswaController::class, 'deleteAnggota'])->name('anggota.delete');

    Route::get('/pengajuan/{id}/berkas', [MahasiswaController::class, 'berkas'])->name('berkas');
    Route::post('/pengajuan/{id}/berkas', [MahasiswaController::class, 'storeBerkas'])->name('berkas.store');
    Route::put('/berkas/{id}', [MahasiswaController::class, 'updateBerkas'])->name('berkas.update');
    Route::delete('/berkas/{id}', [MahasiswaController::class, 'deleteBerkas'])->name('berkas.delete');

    Route::get('/profil', [MahasiswaController::class, 'profil'])->name('profil');
    Route::put('/profil', [MahasiswaController::class, 'updateProfil'])->name('profil.update');
});
