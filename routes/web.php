<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EskulController;
use App\Http\Controllers\GaleriController;

Route::get('/', function () {
    return view('index');
});
Route::get('/home', function () {
    return view('index');
});
Route::get('/profil', function () {
    return view('profil');
});
Route::get('/galeri', function () {
    return view('galeri');
});
Route::get('/kontak', function () {
    return view('kontak');
});
//eskul
Route::get('/eskul',[EskulController::class, 'index']);

//galeri
Route::get('/galeri',[GaleriController::class, 'index']);

//berita


