<?php

use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Halaman & Proses Login
Route::get('/login', [UserController::class, 'index'])->name('login');
Route::post('/login', [UserController::class, 'prosesLogin'])->name('login.proses');
Route::post('/logout', [UserController::class, 'logout'])->name('logout');

// Contoh Route Dashboard per Role (terproteksi domain email)
Route::middleware(['auth', 'role.email:mahasiswa'])->group(function () {
    Route::get('/mahasiswa/dashboard', function () {
        return 'Dashboard Mahasiswa — Halo, ' . auth()->user()->name;
    })->name('mahasiswa.dashboard');
});

Route::middleware(['auth', 'role.email:dosen'])->group(function () {
    Route::get('/dosen/dashboard', function () {
        return 'Dashboard Dosen — Halo, ' . auth()->user()->name;
    })->name('dosen.dashboard');
});

Route::middleware(['auth', 'role.email:admin'])->group(function () {
    Route::get('/admin/dashboard', function () {
        return 'Dashboard Admin — Halo, ' . auth()->user()->name;
    })->name('admin.dashboard');
});