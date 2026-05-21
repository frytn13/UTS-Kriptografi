<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PlayfairController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sinilah rute aplikasi Playfair OS didaftarkan.
| Semua rute diarahkan ke PlayfairController.
|
*/

// 1. Rute Halaman Utama (Visualizer & Form Input)
Route::get('/', [PlayfairController::class, 'index'])->name('playfair.index');

// 2. Rute Pemrosesan Algoritma (Menerima input POST dari form)
Route::post('/process', [PlayfairController::class, 'process'])->name('playfair.process');

// 3. Rute Halaman Edukasi: Teori Algoritma
Route::get('/about', [PlayfairController::class, 'about'])->name('playfair.about');

// 4. Rute Halaman Edukasi: Kalkulasi Matematis & Modulo
Route::get('/math', [PlayfairController::class, 'math'])->name('playfair.math');
