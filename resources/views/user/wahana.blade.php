@extends('layouts.app')

@section('title', 'Wahana & Fasilitas | The Forest Island Purwokerto')

@section('content')
    @php
        $wahanas = [
            [
                'name' => 'Kolam Anak',
                'tagline' => 'SERUNYA BERMAIN AIR',
                'tone' => 'text-sky-700',
                'description' => 'Area kolam dengan kedalaman 40–60 cm, cocok untuk anak-anak bermain air bersama keluarga.',
                'tags' => ['Kolam anak', 'Kedalaman 40–60 cm'],
                'image' => 'images/tfi/wahana-1.jpg',
            ],
            [
                'name' => 'Kolam Renang',
                'tagline' => 'SEGAR DARI ALAM',
                'tone' => 'text-emerald-800',
                'description' => 'Nikmati kesegaran berenang dengan air pegunungan alami di tengah suasana yang sejuk.',
                'tags' => ['Air pegunungan', 'Suasana sejuk'],
                'image' => 'images/tfi/wahana-2.jpg',
            ],
            [
                'name' => 'Taman Dinosaurus',
                'tagline' => 'PETUALANGAN KELUARGA',
                'tone' => 'text-amber-700',
                'description' => 'Jelajahi taman dinosaurus dan temukan pengalaman seru untuk dinikmati bersama keluarga.',
                'tags' => ['Wisata keluarga', 'Spot foto'],
                'image' => 'images/tfi/wahana-3.jpg',
            ],
            [
                'name' => 'Gazebo',
                'tagline' => 'NYAMAN BERSAMA KELUARGA',
                'tone' => 'text-violet-700',
                'description' => 'Beristirahat dan berkumpul bersama keluarga di gazebo setelah menikmati berbagai aktivitas.',
                'tags' => ['Tempat berkumpul', 'Area santai'],
                'image' => 'images/tfi/wahana-4.jpg',
            ],
        ];
    @endphp

    <section class="bg-[#fbfcf8] px-5 py-14 sm:px-8 sm:py-16">
        <div class="mx-auto max-w-6xl">
            <header class="text-center">
                <h1 class="text-3xl font-bold tracking-tight text-emerald-950 sm:text-4xl">Alasan Kamu Harus Berkunjung</h1>
                <p class="mt-2 text-sm text-slate-600 sm:text-base">Jelajahi berbagai keseruan dan fasilitas favorit di sini.</p>
            </header>

            <div class="mt-10 grid grid-cols-1 gap-6 sm:mt-12 lg:grid-cols-2">
                @foreach ($wahanas as $wahana)
                    <article class="flex flex-col items-start gap-5 rounded-2xl border border-slate-200/70 bg-white p-5 shadow-xs transition hover:-translate-y-0.5 hover:shadow-sm sm:flex-row sm:items-center">
                        <img
                            src="{{ asset($wahana['image']) }}"
                            onerror="this.onerror=null;this.src='{{ asset('images/tfi/hero-placeholder.svg') }}'"
                            alt="{{ $wahana['name'] }}"
                            class="h-44 w-full shrink-0 rounded-xl bg-emerald-100 object-cover sm:h-40 sm:w-44"
                        >

                        <div class="flex-1">
                            <h2 class="text-lg font-bold text-emerald-950">{{ $wahana['name'] }}</h2>
                            <p class="mt-1 text-[11px] font-bold tracking-wider {{ $wahana['tone'] }}">{{ $wahana['tagline'] }}</p>
                            <p class="mt-2 text-xs leading-relaxed text-slate-600 sm:text-sm">{{ $wahana['description'] }}</p>
                            <div class="mt-4 flex flex-wrap items-center gap-x-2 gap-y-1 text-[11px] font-medium text-slate-500">
                                @foreach ($wahana['tags'] as $tag)
                                    @if (! $loop->first)
                                        <span aria-hidden="true">•</span>
                                    @endif
                                    <span>{{ $tag }}</span>
                                @endforeach
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
