<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('user.home', [
        'whatsappUrl' => 'https://wa.me/?text='.rawurlencode('Halo The Forest Island Purwokerto, saya ingin bertanya tentang tiket dan fasilitas.'),
    ]);
})->name('home');

Route::get('/wahana', function () {
    return view('user.wahana', [
        'whatsappUrl' => 'https://wa.me/?text='.rawurlencode('Halo The Forest Island Purwokerto, saya ingin bertanya tentang tiket dan fasilitas.'),
    ]);
})->name('wahana');
