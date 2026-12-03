<?php

use App\Http\Controllers\Admin\AttractionController;
use App\Http\Controllers\Admin\GalleryPhotoController;
use App\Http\Controllers\Admin\TicketOfferController;
use App\Models\Attraction;
use App\Models\GalleryPhoto;
use App\Models\TicketOffer;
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

    Route::get('/tiket-promo', [TicketOfferController::class, 'index'])->name('tiket-promo');
    Route::get('/tiket-promo/create', [TicketOfferController::class, 'create'])->name('tiket-promo.create');
    Route::post('/tiket-promo', [TicketOfferController::class, 'store'])->name('tiket-promo.store');
    Route::get('/tiket-promo/{ticketOffer}/edit', [TicketOfferController::class, 'edit'])->name('tiket-promo.edit');
    Route::put('/tiket-promo/{ticketOffer}', [TicketOfferController::class, 'update'])->name('tiket-promo.update');
    Route::delete('/tiket-promo/{ticketOffer}', [TicketOfferController::class, 'destroy'])->name('tiket-promo.destroy');

    Route::get('/galeri', [GalleryPhotoController::class, 'index'])->name('galeri.index');
    Route::get('/galeri/create', [GalleryPhotoController::class, 'create'])->name('galeri.create');
    Route::post('/galeri', [GalleryPhotoController::class, 'store'])->name('galeri.store');
    Route::get('/galeri/{galleryPhoto}/edit', [GalleryPhotoController::class, 'edit'])->name('galeri.edit');
    Route::put('/galeri/{galleryPhoto}', [GalleryPhotoController::class, 'update'])->name('galeri.update');

    Route::get('/wahana-fasilitas', [AttractionController::class, 'index'])->name('wahana');
    Route::get('/wahana-fasilitas/create', [AttractionController::class, 'create'])->name('wahana.create');
    Route::post('/wahana-fasilitas', [AttractionController::class, 'store'])->name('wahana.store');
    Route::get('/wahana-fasilitas/{attraction}/edit', [AttractionController::class, 'edit'])->name('wahana.edit');
    Route::put('/wahana-fasilitas/{attraction}', [AttractionController::class, 'update'])->name('wahana.update');
    Route::delete('/wahana-fasilitas/{attraction}', [AttractionController::class, 'destroy'])->name('wahana.destroy');
});

Route::get('/', function () {
    return view('user.home', [
        'whatsappUrl' => 'https://wa.me/?text='.rawurlencode('Halo The Forest Island Purwokerto, saya ingin bertanya tentang tiket dan fasilitas.'),
    ]);
})->name('home');

Route::get('/wahana', function () {
    return view('user.wahana', [
        'attractions' => Attraction::query()->orderBy('id')->get(),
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
        'offers' => TicketOffer::query()->orderBy('id')->get(),
        'whatsappUrl' => 'https://wa.me/?text='.rawurlencode('Halo The Forest Island Purwokerto, saya ingin bertanya tentang tiket dan fasilitas.'),
    ]);
})->name('promo');
