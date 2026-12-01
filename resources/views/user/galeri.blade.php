@extends('layouts.app')

@section('title', 'Galeri | The Forest Island Purwokerto')

@section('content')
    @php
        $galleries = [
            ['category' => 'Foto', 'title' => 'Outdoor Luas', 'caption' => 'Sejuk dan Rapih', 'image' => 'images/tfi/galeri-1.jpg'],
            ['category' => 'Keluarga', 'title' => 'Kolam Anak', 'caption' => 'Nyaman untuk keluarga', 'image' => 'images/tfi/galeri-2.jpg'],
            ['category' => 'Trendy', 'title' => 'Spot Foto', 'caption' => 'Backdrops Aestetik', 'image' => 'images/tfi/galeri-3.jpg'],
            ['category' => 'Kuliner', 'title' => 'Cafe & Resto', 'caption' => 'Tempat istirahat', 'image' => 'images/tfi/galeri-4.jpg'],
            ['category' => 'View', 'title' => 'Taman Dinosaurus', 'caption' => 'Aneka Jenis Dinosaurus', 'image' => 'images/tfi/galeri-5.jpg'],
            ['category' => 'Fresh', 'title' => 'Kolam Dewasa', 'caption' => 'Segar & bersih', 'image' => 'images/tfi/galeri-6.jpg'],
            ['category' => 'Relaks', 'title' => 'Gazebo', 'caption' => 'Santai & nyaman', 'image' => 'images/tfi/galeri-7.jpg'],
            ['category' => 'Mudah', 'title' => 'Akses & Parkir', 'caption' => 'Nyaman sebelum masuk', 'image' => 'images/tfi/galeri-8.jpg'],
        ];
    @endphp

    <section class="bg-[#fbfcf8] px-5 py-14 sm:px-8 sm:py-16">
        <div class="mx-auto max-w-7xl">
            <header class="text-center">
                <h1 class="text-3xl font-bold tracking-tight text-emerald-950 sm:text-4xl">Galeri Cepat: Rasakan Suasananya</h1>
                <p class="mt-2 text-sm text-slate-600 sm:text-base">Preview spot foto, suasana kolam, dan area resort.</p>
                <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                    <a href="{{ route('home') }}#lokasi" class="rounded-full border border-slate-200 bg-white px-5 py-2.5 text-xs font-semibold text-slate-700 shadow-xs transition hover:border-emerald-300 hover:text-emerald-800">
                        Lihat Lokasi
                    </a>
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="rounded-full bg-emerald-950 px-5 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-800">
                        Reservasi via WhatsApp
                    </a>
                </div>
            </header>

            <div class="mt-10 grid grid-cols-1 gap-5 sm:mt-12 sm:grid-cols-2 sm:gap-6 lg:grid-cols-4">
                @foreach ($galleries as $gallery)
                    <article class="group overflow-hidden rounded-2xl border border-slate-200/70 bg-white shadow-xs transition hover:shadow-md">
                        <div class="relative aspect-[4/3] w-full overflow-hidden bg-emerald-100">
                            <img
                                src="{{ asset($gallery['image']) }}"
                                onerror="this.onerror=null;this.src='{{ asset('images/tfi/hero-placeholder.svg') }}'"
                                alt="{{ $gallery['title'] }}"
                                class="h-full w-full object-cover transition duration-300 group-hover:scale-105"
                            >
                            <span class="absolute top-3 left-3 rounded-full bg-slate-900/65 px-2.5 py-1 text-[10px] font-semibold text-white backdrop-blur-xs">
                                {{ $gallery['category'] }}
                            </span>
                        </div>
                        <div class="p-4">
                            <h2 class="text-sm font-bold text-emerald-950">{{ $gallery['title'] }}</h2>
                            <p class="mt-0.5 text-xs text-slate-500">{{ $gallery['caption'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
