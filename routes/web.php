<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuestionnaireController;

// 1. Halaman Utama (Welcome)
Route::get('/', function () {
    return view('welcome');
}); // <--- Perhatikan: Fungsi ini harus ditutup di sini dengan });

// 2. Halaman Form Tes Karir
Route::get('/tes-karir', [QuestionnaireController::class, 'showForm'])->name('tes.form');

// 3. Proses Hasil Tes Karir
Route::post('/tes-karir/hasil', [QuestionnaireController::class, 'process'])->name('tes.process');