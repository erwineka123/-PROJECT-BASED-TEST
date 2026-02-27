<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::post('/mahasiswa', [\App\Http\Controllers\MahasiswaController::class, 'store']);
Route::get('/mahasiswa', [\App\Http\Controllers\MahasiswaController::class, 'index']);