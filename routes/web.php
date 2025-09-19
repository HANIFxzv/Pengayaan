<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EskulController;

Route::get('/', function () {
    return view('index');
});

Route::get('/profile', function () {
    return view('Profil');
});

Route::get('/misi', function () {
    return view('Tambahan.Misi');    
});

Route::get('/identitas', function () {
    return view('Tambahan.Identitas');    
});

Route::get('/eskul',[EskulController::class, 'index']);

Route::get('/galeri', function () {
    return view('Galeri');    
});

Route::get('/kontak', function () {
    return view('Kontak');    
});

