@extends('layouts.app')

@section('title', 'Tiket & Promo | The Forest Island Purwokerto')

@section('content')
    @php
        $topPackages = [
            [
                'category' => 'TIKET REGULER',
                'categoryTone' => 'text-emerald-600',
                'title' => 'Weekdays',
                'price' => 'Rp 10.000',
                'priceSuffix' => '/orang',
                'description' => 'Berenang di hari kerja dengan suasana tenang, air pegunungan segar, dan akses ke seluruh spot pemandangan.',
                'image' => 'images/tfi/promo-weekdays.jpg',
                'imageBadge' => 'Senin - Kamis',
                'button' => 'Pesan Tiket',
                'featured' => true,
            ],
            [
                'category' => 'TIKET WEEKEND',
                'categoryTone' => 'text-rose-600',
                'title' => 'Weekend',
                'price' => 'Rp 15.000',
                'priceSuffix' => '/orang',
                'description' => 'Berenang di akhir pekan dengan hiburan live music akustik dan akses seluruh spot pemandangan.',
                'image' => 'images/tfi/promo-weekend.jpg',
                'imageBadge' => 'Sabtu - Minggu',
                'button' => 'Pesan Tiket',
                'featured' => false,
            ],
            [
                'category' => 'SEWA AULA',
                'categoryTone' => 'text-violet-600',
                'title' => 'Aula Acara & Rapat Serbaguna',
                'price' => 'Rp 250.000',
                'priceSuffix' => '/sesi',
                'description' => 'Ruang serbaguna yang luas dan nyaman untuk rapat kerja, acara gathering, hingga perayaan wisuda sekolah.',
                'image' => 'images/tfi/promo-aula.jpg',
                'imageBadge' => null,
                'button' => 'Sewa Aula',
                'featured' => false,
            ],
        ];

        $bottomPackages = [
            [
                'category' => 'PAKET SEWA SOUND SYSTEM',
                'categoryTone' => 'text-rose-600',
                'title' => 'Solusi Audio Praktis & Lengkap',
                'price' => 'Rp 140.000',
                'priceSuffix' => '/paket',
                'description' => 'Paket sewa sound system lengkap dengan mic wireless dan koneksi audio praktis untuk kebutuhan acara maupun gathering.',
                'image' => 'images/tfi/promo-sound.jpg',
                'imageBadge' => 'BEST VALUE',
                'imageBadgeTone' => 'bg-rose-600',
                'button' => 'Pesan Paket Sound System',
            ],
            [
                'category' => 'PROMO MINGGUAN',
                'categoryTone' => 'text-emerald-600',
                'title' => 'Khusus periode berjalan',
                'price' => 'Diskon s/d 25%',
                'priceSuffix' => null,
                'description' => 'Paket promo musiman dengan potongan khusus untuk pemesanan rombongan via WhatsApp.',
                'image' => 'images/tfi/promo-mingguan.jpg',
                'imageBadge' => 'PROMO',
                'imageBadgeTone' => 'bg-emerald-500',
                'button' => 'Klaim Promo Ini',
            ],
        ];
    @endphp

    <section id="paket-tiket" class="bg-[#fbfcf8] px-5 py-14 sm:px-8 sm:py-16">
        <div class="mx-auto max-w-6xl">
            <header class="text-center">
                <h1 class="text-3xl font-bold tracking-tight text-emerald-950 sm:text-4xl">Tiket &amp; Promo</h1>
                <p class="mt-2 text-sm text-slate-600 sm:text-base">Klik 'Pesan Sekarang' untuk langsung ke WhatsApp.</p>
            </header>

            <div class="mt-10 grid grid-cols-1 gap-6 sm:mt-12 md:grid-cols-3">
                @foreach ($topPackages as $package)
                    <article @class([
                        'overflow-hidden rounded-2xl bg-white transition',
                        'border-2 border-emerald-700 shadow-md' => $package['featured'],
                        'border border-slate-200/80 shadow-xs' => ! $package['featured'],
                    ])>
                        <div class="relative aspect-[16/9] w-full overflow-hidden bg-emerald-100">
                            <img
                                src="{{ asset($package['image']) }}"
                                onerror="this.onerror=null;this.src='{{ asset('images/tfi/hero-placeholder.svg') }}'"
                                alt="{{ $package['title'] }}"
                                class="h-full w-full object-cover"
                            >
                            @if ($package['imageBadge'])
                                <span class="absolute bottom-3 right-3 rounded-full bg-slate-900/65 px-2.5 py-1 text-[10px] font-semibold text-white backdrop-blur-xs">
                                    {{ $package['imageBadge'] }}
                                </span>
                            @endif
                        </div>
                        <div class="p-5">
                            <p class="text-[10px] font-bold {{ $package['categoryTone'] }}">{{ $package['category'] }}</p>
                            <h2 class="mt-1 text-lg font-bold leading-snug text-emerald-950">{{ $package['title'] }}</h2>
                            <p class="mt-2">
                                <span class="text-xl font-bold text-emerald-950">{{ $package['price'] }}</span>
                                <span class="text-xs text-slate-500">{{ $package['priceSuffix'] }}</span>
                            </p>
                            <p class="mt-3 min-h-16 text-xs leading-relaxed text-slate-600">{{ $package['description'] }}</p>
                            <a
                                href="https://wa.me/?text={{ rawurlencode('Halo The Forest Island, saya ingin memesan '.$package['title'].'.') }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                @class([
                                    'mt-4 inline-flex w-full items-center justify-center rounded-xl py-2.5 text-xs font-semibold transition',
                                    'bg-[#123f30] text-white hover:bg-emerald-800' => $package['featured'],
                                    'bg-slate-100 text-slate-800 hover:bg-[#123f30] hover:text-white' => ! $package['featured'],
                                ])
                            >
                                {{ $package['button'] }}
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mx-auto mt-6 grid max-w-4xl grid-cols-1 gap-6 md:grid-cols-2">
                @foreach ($bottomPackages as $package)
                    <article class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs transition">
                        <div class="relative aspect-[16/9] w-full overflow-hidden bg-emerald-100">
                            <img
                                src="{{ asset($package['image']) }}"
                                onerror="this.onerror=null;this.src='{{ asset('images/tfi/hero-placeholder.svg') }}'"
                                alt="{{ $package['title'] }}"
                                class="h-full w-full object-cover"
                            >
                            <span @class([
                                'absolute left-3 top-3 rounded-full px-2.5 py-0.5 text-[10px] font-bold text-white',
                                $package['imageBadgeTone'],
                            ])>
                                {{ $package['imageBadge'] }}
                            </span>
                        </div>
                        <div class="p-5">
                            <p class="text-[10px] font-bold {{ $package['categoryTone'] }}">{{ $package['category'] }}</p>
                            <h2 class="mt-1 text-lg font-bold leading-snug text-emerald-950">{{ $package['title'] }}</h2>
                            <p class="mt-2">
                                <span class="text-xl font-bold text-emerald-950">{{ $package['price'] }}</span>
                                @if ($package['priceSuffix'])
                                    <span class="text-xs text-slate-500">{{ $package['priceSuffix'] }}</span>
                                @endif
                            </p>
                            <p class="mt-3 min-h-16 text-xs leading-relaxed text-slate-600">{{ $package['description'] }}</p>
                            <a
                                href="https://wa.me/?text={{ rawurlencode('Halo The Forest Island, saya ingin memesan '.$package['title'].'.') }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="mt-4 inline-flex w-full items-center justify-center rounded-xl bg-slate-100 py-2.5 text-xs font-semibold text-slate-800 transition hover:bg-[#123f30] hover:text-white"
                            >
                                {{ $package['button'] }}
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <aside class="mt-12 flex flex-col items-start justify-between gap-6 rounded-2xl bg-[#123f30] px-6 py-8 text-white sm:px-10 sm:py-10 md:flex-row md:items-center">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">Rencanakan Acara Anda Tanpa Ribet</h2>
                    <p class="mt-2 max-w-lg text-xs text-emerald-100/80 sm:text-sm">Jangan sampai kehabisan tempat untuk acara spesial Anda. Amankan slot sewa aula via WhatsApp sekarang.</p>
                </div>
                <div class="flex flex-wrap items-center gap-4">
                    <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-5 py-3 text-xs font-bold text-white transition hover:bg-emerald-400">
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" aria-hidden="true">
                            <path d="M20 11.5a8.4 8.4 0 0 1-12.4 7.4L4 20l1.2-3.4A8.4 8.4 0 1 1 20 11.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                            <path d="M9 8.5c.3-.5.6-.5 1-.5l.8 1.8-.8.9c.7 1.3 1.7 2.2 3 2.8l.8-.9 1.8.8c0 .4-.1.8-.5 1-1 .6-2.4.2-4.1-.8-1.6-1-2.8-2.4-3-3.6-.1-.6.3-1.2 1-1.5Z" fill="currentColor"/>
                        </svg>
                        Hubungi Kami
                    </a>
                    <a href="#paket-tiket" class="text-xs font-semibold text-emerald-100 transition hover:text-white">Lihat Paket Lagi ↑</a>
                </div>
            </aside>
        </div>
    </section>
@endsection
