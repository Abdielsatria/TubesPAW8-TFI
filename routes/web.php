<?php

use Illuminate\Support\Facades\Route;

Route::get('/admin/login', function () {
    return view('admin.login', [
        'whatsappUrl' => 'https://wa.me/?text='.rawurlencode('Halo The Forest Island Purwokerto, saya ingin bertanya tentang tiket dan fasilitas.'),
    ]);
})->name('admin.login');

Route::post('/admin/login', function () {
    return redirect('/admin/dashboard');
})->name('admin.login.submit');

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
