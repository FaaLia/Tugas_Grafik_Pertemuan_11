<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GrafikMahasiswaController;

// Jalur url untuk mengakses dashboard EDA Kelulusan
Route::get('/praktikum-eda', [GrafikMahasiswaController::class, 'index'])->name('praktikum.eda');