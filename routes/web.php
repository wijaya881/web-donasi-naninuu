<?php


use App\Http\Controllers\donasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/', [donasiController::class, 'index'])->name('home');
Route::get('/donasi/baru', [donasiController::class, 'create'])->name('donasi.create');
Route::post('/donasi/simpan', [donasiController::class, 'store'])->name('donasi.store');
Route::get('/donasi/riwayat', [donasiController::class, 'daftardonasi'])->name('donasi.history');