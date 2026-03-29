<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AspirasiController;
use App\Http\Controllers\AuthController;

// --- HALAMAN UTAMA (LANDING PAGE) ---
Route::get('/', function () {
    return view('welcome');
});

// --- FITUR SISWA ---
// Form Kirim Aspirasi
// Halaman Form Siswa sekaligus Histori
Route::get('/layanan-siswa', [AspirasiController::class, 'index'])->name('aspirasi.form');
Route::post('/aspirasi/simpan', [AspirasiController::class, 'store'])->name('aspirasi.store');

// Cek Histori & Progres (Sesuai Gambar Kerja)
Route::get('/cek-histori', [AspirasiController::class, 'histori'])->name('aspirasi.histori');


// --- FITUR ADMIN (LOGIN/LOGOUT) ---
Route::get('/login-admin', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login-admin', [AuthController::class, 'login'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');


// --- DASHBOARD ADMIN (PROTECTED) ---
Route::get('/admin', [AspirasiController::class, 'adminIndex'])->name('admin.dashboard');
Route::post('/admin/feedback/{id}', [AspirasiController::class, 'updateFeedback'])->name('admin.feedback');
Route::delete('/admin/hapus/{id}', [AspirasiController::class, 'destroy'])->name('admin.delete');
