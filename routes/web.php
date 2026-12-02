<?php

use App\Http\Controllers\Admin\GalleryPhotoController;
use App\Models\GalleryPhoto;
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

    Route::post('/logout', function () {
        return redirect()->route('admin.login');
    })->name('logout');

    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');

    Route::get('/tiket-promo', function () {
        return view('admin.placeholder', [
            'sectionTitle' => 'Tiket & Promo',
        ]);
    })->name('tiket-promo');

    Route::get('/galeri', [GalleryPhotoController::class, 'index'])->name('galeri.index');
    Route::get('/galeri/create', [GalleryPhotoController::class, 'create'])->name('galeri.create');
    Route::post('/galeri', [GalleryPhotoController::class, 'store'])->name('galeri.store');
    Route::get('/galeri/{galleryPhoto}/edit', [GalleryPhotoController::class, 'edit'])->name('galeri.edit');
    Route::put('/galeri/{galleryPhoto}', [GalleryPhotoController::class, 'update'])->name('galeri.update');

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
        'galleries' => GalleryPhoto::query()
            ->orderBy('position')
            ->orderBy('id')
            ->get(),
        'whatsappUrl' => 'https://wa.me/?text='.rawurlencode('Halo The Forest Island Purwokerto, saya ingin bertanya tentang tiket dan fasilitas.'),
    ]);
})->name('galeri');

Route::get('/promo', function () {
    return view('user.promo', [
        'whatsappUrl' => 'https://wa.me/?text='.rawurlencode('Halo The Forest Island Purwokerto, saya ingin bertanya tentang tiket dan fasilitas.'),
    ]);
})->name('promo');
