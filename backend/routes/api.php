<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

// Route::get('/mahasiswa', function (Request $request) {
//     return $request->mahasiswa();
// })->middleware('auth:sanctum');

// route API mahasiswa
Route::get('/mahasiswa', function () {
    return \App\Models\Mahasiswa::all();
});

Route::post('/mahasiswa', function (){
    return \App\Models\Mahasiswa::create(request()->all());
});

Route::get('/mahasiswa/{id}', function ($id) {
    return \App\Models\Mahasiswa::findOrFail($id);
});