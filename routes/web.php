<?php

use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', function () {
        return view('admin.login', [
            'whatsappUrl' => 'https://wa.me/?text='.rawurlencode('Halo The Forest Island Purwokerto, saya ingin bertanya tentang tiket dan fasilitas.'),
        ]);
    })->name('login');

    Route::post('/login', function () {
        return redirect()->route('admin.dashboard');
    })->name('login.submit');

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::get('/tiket-promo', function () {
        return view('admin.placeholder', [
            'sectionTitle' => 'Tiket & Promo',
        ]);
    })->name('tiket-promo');

    Route::get('/galeri', function () {
        return view('admin.placeholder', [
            'sectionTitle' => 'Galeri Foto',
        ]);
    })->name('galeri');

    Route::get('/wahana-fasilitas', function () {
        return view('admin.placeholder', [
            'sectionTitle' => 'Wahana & Fasilitas',
        ]);
    })->name('wahana');
});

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

Route::get('/galeri', function () {
    return view('user.galeri', [
        'whatsappUrl' => 'https://wa.me/?text='.rawurlencode('Halo The Forest Island Purwokerto, saya ingin bertanya tentang tiket dan fasilitas.'),
    ]);
})->name('galeri');

Route::get('/promo', function () {
    return view('user.promo', [
        'whatsappUrl' => 'https://wa.me/?text='.rawurlencode('Halo The Forest Island Purwokerto, saya ingin bertanya tentang tiket dan fasilitas.'),
    ]);
})->name('promo');
