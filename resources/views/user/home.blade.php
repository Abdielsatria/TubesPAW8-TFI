@extends('layouts.app')

@section('title', 'The Forest Island Purwokerto | Wisata Kolam Renang')

@section('content')
    @php
        $facilities = [
            ['name' => 'Lounge Santai', 'caption' => 'Area duduk & suasana nyaman', 'icon' => 'lounge', 'tone' => 'bg-blue-100 text-blue-600'],
            ['name' => 'Area Bilas & Ruang Ganti', 'caption' => 'Tempat bilas bersih', 'icon' => 'shower', 'tone' => 'bg-emerald-100 text-emerald-700'],
            ['name' => 'Gazebo', 'caption' => 'Tempat berkumpul keluarga', 'icon' => 'gazebo', 'tone' => 'bg-amber-100 text-amber-700'],
            ['name' => 'Area Parkir', 'caption' => 'Kendaraan lebih terarah', 'icon' => 'parking', 'tone' => 'bg-violet-100 text-violet-600'],
            ['name' => 'Toilet & Kebersihan', 'caption' => 'Fasilitas terjaga', 'icon' => 'toilet', 'tone' => 'bg-teal-100 text-teal-700'],
            ['name' => 'Perawatan Kolam', 'caption' => 'Kualitas air dijaga', 'icon' => 'care', 'tone' => 'bg-yellow-100 text-yellow-700'],
            ['name' => 'Fasilitas Keluarga', 'caption' => 'Alur pengunjung lebih mudah', 'icon' => 'family', 'tone' => 'bg-orange-100 text-orange-600'],
            ['name' => 'Arah Akses', 'caption' => 'Panduan area masuk & sekitar', 'icon' => 'access', 'tone' => 'bg-rose-100 text-rose-600'],
        ];

        $information = [
            ['icon' => 'pin', 'tone' => 'bg-emerald-100 text-emerald-700', 'title' => 'Alamat', 'text' => 'Jl. Raya Baturaden Km. 6, Pandak, Baturaden. Berada tepat di pinggir jalan dengan area parkir bus dan mobil yang luas.'],
            ['icon' => 'clock', 'tone' => 'bg-amber-100 text-amber-700', 'title' => 'Jam Buka', 'text' => 'Senin–Minggu: 07.00–16.00 WIB. Cek promo untuk mendapatkan keuntungan, kecuali Jumat.'],
            ['icon' => 'ticket', 'tone' => 'bg-blue-100 text-blue-700', 'title' => 'Sering Ditanyakan: Tiket Bisa Online?', 'text' => 'Bisa. Pesan via WhatsApp untuk rombongan serta konfirmasi ketersediaan dan jam kunjungan secara instan tanpa perlu antre di loket fisik.'],
            ['icon' => 'check', 'tone' => 'bg-purple-100 text-purple-700', 'title' => 'Sering Ditanyakan: Sudah Termasuk Fasilitas?', 'text' => 'Sebagian fasilitas tergantung paket. Chat WhatsApp untuk detail paket yang dipilih seperti gazebo, atau makan siang.'],
            ['icon' => 'child', 'tone' => 'bg-rose-100 text-rose-700', 'title' => 'Sering Ditanyakan: Batas Usia Kolam Anak?', 'text' => 'Tersedia area kolam anak yang lebih aman dengan kedalaman 40–60 cm untuk anak balita hingga usia 10 tahun.'],
            ['icon' => 'bag', 'tone' => 'bg-teal-100 text-teal-700', 'title' => 'Sering Ditanyakan: Apa yang Harus Dibawa?', 'text' => 'Pakailah baju renang yang nyaman, bawa handuk pribadi (opsional), pakaian ganti, dan siapkan bukti tiket/konfirmasi WhatsApp.'],
        ];
    @endphp

    <section id="beranda" class="overflow-hidden border-b border-emerald-100/80">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 py-12 sm:px-8 sm:py-16 lg:grid-cols-[1fr_1.04fr] lg:gap-14 lg:py-16">
            <div class="order-2 lg:order-1">
                <span class="inline-flex items-center gap-2 rounded-full border border-emerald-200/80 bg-emerald-50/80 px-3 py-1.5 text-[10px] font-bold tracking-wide text-emerald-800">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    AIR PEGUNUNGAN ALAMI <span class="text-emerald-400">•</span> BERSIH &amp; SEGAR
                </span>
                <h1 class="mt-5 max-w-xl text-4xl font-bold leading-[1.08] tracking-tight text-emerald-950 sm:text-5xl">
                    Nikmati Kesegaran Berenang di Tengah Sejuknya Air Pegunungan
                </h1>
                <p class="mt-4 max-w-xl text-sm leading-6 text-slate-600 sm:text-[15px]">
                    Rasakan kesegaran kolam berlatar pemandangan hutan alami. Pesan tiket harian dan paket keluarga dengan mudah via WhatsApp.
                </p>

                <div id="promo" class="mt-6 flex flex-wrap items-center gap-3">
                    <a href="{{ route('promo') }}" class="inline-flex min-h-11 items-center justify-center rounded-xl border border-slate-200 bg-white px-5 text-xs font-semibold text-slate-800 shadow-sm transition hover:border-emerald-300 hover:bg-emerald-50">
                        Lihat Promo
                    </a>
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-emerald-950 px-5 text-xs font-semibold text-white shadow-md shadow-emerald-950/15 transition hover:bg-emerald-800">
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" aria-hidden="true">
                            <path d="M20 11.5a8.4 8.4 0 0 1-12.4 7.4L4 20l1.2-3.4A8.4 8.4 0 1 1 20 11.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                            <path d="M9 8.5c.3-.5.6-.5 1-.5l.8 1.8-.8.9c.7 1.3 1.7 2.2 3 2.8l.8-.9 1.8.8c0 .4-.1.8-.5 1-1 .6-2.4.2-4.1-.8-1.6-1-2.8-2.4-3-3.6-.1-.6.3-1.2 1-1.5Z" fill="currentColor"/>
                        </svg>
                        Hubungi Kami
                    </a>
                </div>

                <div class="mt-6 flex flex-wrap gap-x-5 gap-y-2 border-t border-slate-200/70 pt-4 text-[10px] font-medium text-slate-600">
                    <span class="inline-flex items-center gap-1.5">
                        <svg viewBox="0 0 20 20" class="h-3.5 w-3.5 text-emerald-800" fill="none" aria-hidden="true"><path d="M10 2.5c2.4 2.6 3.5 4.8 3.5 7a3.5 3.5 0 1 1-7 0c0-2.2 1.1-4.4 3.5-7Z" stroke="currentColor" stroke-width="1.5"/><path d="M10 11v4" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/></svg>
                        Udara Sejuk 22°C
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <svg viewBox="0 0 20 20" class="h-3.5 w-3.5 text-emerald-800" fill="none" aria-hidden="true"><path d="M10 2.5v15M5.5 5.5 10 2.5l4.5 3M5.5 14.5 10 17.5l4.5-3M3 10h14" stroke="currentColor" stroke-width="1.4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Sumber Mata Air Asli
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <svg viewBox="0 0 20 20" class="h-3.5 w-3.5 text-emerald-800" fill="none" aria-hidden="true"><path d="M10 2.5 16 5v4.3c0 3.6-2.5 6.4-6 8.2-3.5-1.8-6-4.6-6-8.2V5l6-2.5Z" stroke="currentColor" stroke-width="1.5"/><path d="m7.5 9.8 1.7 1.7 3.4-3.6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>
                        Aman Buat Anak
                    </span>
                </div>
            </div>

            <div id="galeri" class="relative order-1 mx-auto w-full max-w-2xl lg:order-2">
                <div class="overflow-hidden rounded-[1.4rem] border-[5px] border-white bg-emerald-100 shadow-[0_22px_45px_-22px_rgba(15,46,34,0.38)] ring-1 ring-slate-200/70">
                    <img src="{{ asset('images/tfi/hero-placeholder.svg') }}" alt="Ilustrasi kolam renang dan suasana alam The Forest Island Purwokerto" class="aspect-[1.14/1] w-full object-cover sm:aspect-[1.25/1]">
                </div>
                <div class="absolute inset-x-4 bottom-4 flex items-center justify-between gap-3 rounded-xl border border-white/80 bg-white/95 p-3 shadow-lg backdrop-blur sm:inset-x-5 sm:bottom-5 sm:p-4">
                    <div class="min-w-0">
                        <p class="text-[9px] font-bold tracking-wide text-emerald-800 sm:text-[10px]">THE FOREST ISLAND PURWOKERTO</p>
                        <p class="mt-0.5 truncate text-xs font-semibold text-slate-900 sm:text-sm">Kolam Renang dengan Taman Dinosaurus</p>
                    </div>
                    <span class="inline-flex shrink-0 items-center gap-1 rounded-full bg-amber-50 px-2.5 py-1.5 text-[10px] font-bold text-amber-700">
                        <span aria-hidden="true">★</span> 4.2/5
                    </span>
                </div>
            </div>
        </div>
    </section>

    <section id="wahana" class="bg-[#fbfcf8] px-5 py-14 sm:px-8 sm:py-16">
        <div class="mx-auto max-w-7xl">
            <div class="text-center">
                <h2 class="text-2xl font-bold tracking-tight text-emerald-950 sm:text-3xl">Fasilitas &amp; Kenyamanan</h2>
                <p class="mt-2 text-xs text-slate-600 sm:text-sm">Fasilitas Utama: Ruang Santai, Toilet, Gazebo, dan Area parkir.</p>
                <div class="mt-5 flex flex-wrap justify-center gap-2.5">
                    <a href="{{ route('galeri') }}" class="inline-flex min-h-9 items-center rounded-full border border-slate-200 bg-white px-4 text-[10px] font-semibold text-slate-700 transition hover:border-emerald-300 hover:text-emerald-800">Lihat Galeri</a>
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-9 items-center rounded-full bg-emerald-950 px-4 text-[10px] font-semibold text-white transition hover:bg-emerald-800">Tanya Fasilitas via WhatsApp</a>
                </div>
            </div>

            <div class="mt-9 grid grid-cols-2 gap-x-3 gap-y-6 sm:grid-cols-4 sm:gap-x-5 sm:gap-y-8 lg:mt-10">
                @foreach ($facilities as $facility)
                    <article class="flex flex-col items-center px-1 text-center">
                        <span class="flex h-14 w-14 items-center justify-center rounded-full {{ $facility['tone'] }}">
                            <svg viewBox="0 0 24 24" class="h-7 w-7" fill="none" aria-hidden="true">
                                @switch($facility['icon'])
                                    @case('lounge')
                                        <path d="M5 11V8.5A2.5 2.5 0 0 1 7.5 6h9A2.5 2.5 0 0 1 19 8.5V11M4 12h16v6H4zM6 18v2m12-2v2M4 12a2 2 0 1 1 4 0m8 0a2 2 0 1 1 4 0" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                        @break
                                    @case('shower')
                                        <path d="M4 9a8 8 0 0 1 16 0M3 9h18M8 12v.1m4-.1v.1m4-.1v.1M8 16v.1m4-.1v.1m4-.1v.1M6 5l-1-1m13 1 1-1" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                                        @break
                                    @case('gazebo')
                                        <path d="m3 11 9-7 9 7H3Zm3 0v8m12-8v8M4 20h16M9 11v8m6-8v8" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                        @break
                                    @case('parking')
                                        <rect x="4" y="3" width="16" height="18" rx="3" stroke="currentColor" stroke-width="1.7"/>
                                        <path d="M10 17V7h4a3 3 0 1 1 0 6h-4" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                        @break
                                    @case('toilet')
                                        <path d="M7 4h4v6H7zM13 4h4v6h-4zM5 11h14l-2 7H7l-2-7Zm5 7v2m4-2v2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                        @break
                                    @case('care')
                                        <path d="M12 3v18M5 7h14M5 17h14M7 7l-2 4h4L7 7Zm10 0-2 4h4l-2-4Zm-10 6-2 4h4l-2-4Zm10 0-2 4h4l-2-4Z" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        @break
                                    @case('family')
                                        <circle cx="8" cy="8" r="2.5" stroke="currentColor" stroke-width="1.7"/>
                                        <circle cx="16.5" cy="9" r="2" stroke="currentColor" stroke-width="1.7"/>
                                        <path d="M3.5 19v-2a4.5 4.5 0 0 1 9 0v2m1-5a3.5 3.5 0 0 1 7 0v1m-6 4v-2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                                        @break
                                    @case('access')
                                        <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.7"/>
                                        <path d="m15.8 8.2-2.2 5.4-5.4 2.2 2.2-5.4 5.4-2.2Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                                        @break
                                @endswitch
                            </svg>
                        </span>
                        <p class="mt-2 text-[10px] text-slate-500">{{ $facility['name'] }}</p>
                        <h3 class="mt-0.5 text-[11px] font-semibold leading-4 text-slate-900 sm:text-xs">{{ $facility['caption'] }}</h3>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="lokasi" class="px-5 pb-12 sm:px-8 sm:pb-14">
        <div class="mx-auto grid max-w-7xl overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm md:grid-cols-[0.8fr_1.8fr]">
            <div class="flex flex-col justify-center border-b border-slate-100 p-6 sm:p-8 md:border-b-0 md:border-r">
                <span class="inline-flex w-fit items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-[10px] font-semibold text-emerald-800">
                    <span aria-hidden="true">★</span> 4.2 <span class="text-slate-400">•</span> Pilihan wisata keluarga
                </span>
                <h2 class="mt-4 text-xl font-bold tracking-tight text-emerald-950">The Forest Island Purwokerto</h2>
                <p class="mt-2 text-xs leading-5 text-slate-600">Jl. Raya Baturaden No.Km. 6, Dusun I Pandak, Baturaden, Banyumas, Jawa Tengah.</p>
                <a href="https://www.google.com/maps/search/?api=1&amp;query=The+Forest+Island+Purwokerto" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex w-fit items-center gap-2 text-xs font-semibold text-emerald-800 hover:text-emerald-600">
                    Lihat petunjuk arah
                    <svg viewBox="0 0 20 20" class="h-4 w-4" fill="none" aria-hidden="true"><path d="M4 10h12m-5-5 5 5-5 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/></svg>
                </a>
            </div>
            <div class="min-h-64 bg-emerald-50 sm:min-h-80">
                <iframe
                    title="Peta lokasi The Forest Island Purwokerto"
                    src="https://maps.google.com/maps?q=The%20Forest%20Island%20Purwokerto&t=&z=14&ie=UTF8&iwloc=&output=embed"
                    class="h-full min-h-64 w-full border-0 sm:min-h-80"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen>
                </iframe>
            </div>
        </div>
    </section>

    <section id="faq" class="border-t border-slate-200 bg-[#f9f8f4] px-5 py-14 sm:px-8 sm:py-16">
        <div class="mx-auto max-w-7xl">
            <div class="text-center">
                <h2 class="text-2xl font-bold tracking-tight text-emerald-950 sm:text-3xl">Alamat, Jam Buka, dan Yang Sering Ditanyakan</h2>
                <p class="mt-2 text-xs text-slate-600 sm:text-sm">Informasi ringkas supaya calon pengunjung cepat ambil keputusan.</p>
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="mt-5 inline-flex min-h-9 items-center gap-2 rounded-full bg-emerald-950 px-4 text-[10px] font-semibold text-white transition hover:bg-emerald-800">
                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" aria-hidden="true"><path d="M20 11.5a8.4 8.4 0 0 1-12.4 7.4L4 20l1.2-3.4A8.4 8.4 0 1 1 20 11.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M9 8.5c.3-.5.6-.5 1-.5l.8 1.8-.8.9c.7 1.3 1.7 2.2 3 2.8l.8-.9 1.8.8c0 .4-.1.8-.5 1-1 .6-2.4.2-4.1-.8-1.6-1-2.8-2.4-3-3.6-.1-.6.3-1.2 1-1.5Z" fill="currentColor"/></svg>
                    Hubungi Kami
                </a>
            </div>

            <div class="mt-8 grid gap-3 sm:grid-cols-2 sm:gap-4">
                @foreach ($information as $item)
                    <article class="flex gap-3 rounded-xl border border-slate-200/90 bg-white p-4 shadow-[0_2px_8px_rgba(15,23,42,0.025)] sm:p-5">
                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $item['tone'] }}">
                            <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" aria-hidden="true">
                                @switch($item['icon'])
                                    @case('pin')
                                        <path d="M19 10c0 5-7 11-7 11S5 15 5 10a7 7 0 1 1 14 0Z" stroke="currentColor" stroke-width="1.7"/>
                                        <circle cx="12" cy="10" r="2.2" stroke="currentColor" stroke-width="1.7"/>
                                        @break
                                    @case('clock')
                                        <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.7"/>
                                        <path d="M12 7v5l3 2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                        @break
                                    @case('ticket')
                                        <path d="M4 7h16v4a2 2 0 0 0 0 4v3H4v-3a2 2 0 0 0 0-4V7Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                                        <path d="M13 8v1m0 3v1m0 3v1" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                                        @break
                                    @case('check')
                                        <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.7"/>
                                        <path d="m8 12 2.5 2.5L16 9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                        @break
                                    @case('child')
                                        <circle cx="9" cy="7" r="2" stroke="currentColor" stroke-width="1.7"/>
                                        <circle cx="16" cy="8" r="1.7" stroke="currentColor" stroke-width="1.7"/>
                                        <path d="M5 19v-2a4 4 0 0 1 8 0v2m1-4a3 3 0 0 1 6 0v1m-4 3v-2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                                        @break
                                    @case('bag')
                                        <path d="M5 8h14l1 12H4L5 8Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                                        <path d="M9 8a3 3 0 0 1 6 0m-6 5v.1m6-.1v.1" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                                        @break
                                @endswitch
                            </svg>
                        </span>
                        <div>
                            <h3 class="text-xs font-bold leading-5 text-slate-900 sm:text-sm">{{ $item['title'] }}</h3>
                            <p class="mt-0.5 text-[11px] leading-[1.65] text-slate-600 sm:text-xs">{{ $item['text'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
