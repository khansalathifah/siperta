<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DosenController;
use App\Http\Controllers\MahasiswaController;

Route::get('/', fn()=>redirect()->route('login'));
Route::get('/login',[UserController::class,'index'])->name('login');
Route::post('/login',[UserController::class,'prosesLogin'])->name('login.proses');
Route::post('/logout',[UserController::class,'logout'])->name('logout')->middleware('auth');
Route::get('/profil',[UserController::class,'profil'])->name('akun.profil')->middleware('auth');
Route::get('/guest',[AdminController::class,'guest'])->name('guest.dashboard');

Route::middleware(['auth','role:admin'])->prefix('admin')->name('admin.')->group(function(){
 Route::get('/dashboard',[AdminController::class,'index'])->name('dashboard');
 Route::get('/pengajuan',[AdminController::class,'pengajuan'])->name('pengajuan');
 Route::get('/riwayat',[AdminController::class,'pengajuan'])->name('riwayat');
 Route::patch('/pengajuan/{id}',[AdminController::class,'updatePengajuan'])->name('pengajuan.update');
 Route::get('/data/{jenis}',[AdminController::class,'data'])->name('data');
 Route::post('/data/{jenis}',[AdminController::class,'storeData'])->name('data.store');
 Route::delete('/data/{jenis}/{id}',[AdminController::class,'deleteData'])->name('data.delete');
 Route::get('/data/{jenis}', [AdminController::class, 'data'])->name('data');
 Route::post('/data/{jenis}', [AdminController::class, 'storeData'])->name('data.store');
 Route::get('/data/{jenis}/{id}/edit', [AdminController::class, 'editData'])->name('data.edit');
 Route::put('/data/{jenis}/{id}', [AdminController::class, 'updateData'])->name('data.update');
 Route::delete('/data/{jenis}/{id}', [AdminController::class, 'deleteData'])->name('data.delete'); 
}); 

Route::middleware(['auth','role:dosen'])->prefix('dosen')->name('dosen.')->group(function(){
 Route::get('/dashboard',[DosenController::class,'index'])->name('dashboard');
 Route::get('/pengajuan',[DosenController::class,'pengajuan'])->name('pengajuan');
 Route::patch('/pengajuan/{id}',[DosenController::class,'verifikasi'])->name('pengajuan.verifikasi');
 Route::get('/mata-kuliah',[DosenController::class,'mataKuliah'])->name('matakuliah');
});

Route::middleware(['auth','role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function(){
 Route::get('/dashboard',[MahasiswaController::class,'index'])->name('dashboard');
 Route::get('/pengajuan',[MahasiswaController::class,'create'])->name('pengajuan');
 Route::post('/pengajuan',[MahasiswaController::class,'store'])->name('pengajuan.store');
 Route::get('/profil',[MahasiswaController::class,'profil'])->name('profil');
});
