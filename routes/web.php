<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PengaduanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// routes/web.php
use Illuminate\Support\Facades\DB;

Route::get('/cek-data', function () {
    return [
        'pengaduan' => DB::table('pengaduan')->get(),
        'users' => DB::table('users')->get(),
        'respon' => DB::table('respon')->get(),
        'notifikasi' => DB::table('notifikasi')->get(),
    ];
});

Route::get('/pengaduan', [PengaduanController::class, 'create'])->name('pengaduan.create');
Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');
Route::get('/pengaduan/{id}', [PengaduanController::class, 'show'])->name('pengaduan.show');
// form cek status
Route::get('/cek-pengaduan', [PengaduanController::class, 'cekForm'])->name('pengaduan.cekForm');

// proses pencarian berdasarkan nomor
Route::post('/cek-pengaduan', [PengaduanController::class, 'cekNomor'])->name('pengaduan.cekNomor');



Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
