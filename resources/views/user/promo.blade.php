@extends('layouts.app')

@section('title', 'Tiket & Promo | The Forest Island Purwokerto')

@section('content')
    <section id="paket-tiket" class="bg-[#fbfcf8] px-5 py-14 sm:px-8 sm:py-16">
        <div class="mx-auto max-w-6xl">
            <header class="text-center">
                <h1 class="text-3xl font-bold tracking-tight text-emerald-950 sm:text-4xl">Tiket &amp; Promo</h1>
                <p class="mt-2 text-sm text-slate-600 sm:text-base">Pilih paket wisata yang sesuai dan hubungi kami untuk reservasi.</p>
            </header>

            <div class="mt-10 grid grid-cols-1 gap-6 sm:mt-12 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($offers as $offer)
                    <article class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-xs transition hover:-translate-y-0.5 hover:shadow-sm">
                        <div class="relative aspect-[16/9] w-full overflow-hidden bg-emerald-100">
                            <img src="{{ $offer->imageUrl() }}" alt="{{ $offer->title }}" class="h-full w-full object-cover">
                            <span class="absolute bottom-3 left-3 rounded-full bg-slate-900/70 px-2.5 py-1 text-[10px] font-semibold text-white backdrop-blur-xs">
                                {{ $offer->subtitle }}
                            </span>
                        </div>
                        <div class="p-5">
                            <h2 class="text-lg font-bold leading-snug text-emerald-950">{{ $offer->title }}</h2>
                            <p class="mt-2">
                                <span class="text-xl font-bold text-emerald-950">{{ $offer->price }}</span>
                                @if ($offer->unit)
                                    <span class="text-xs text-slate-500">{{ $offer->unit }}</span>
                                @endif
                            </p>
                            @if ($offer->expiry_date)
                                <p class="mt-1 text-[10px] font-medium text-emerald-800">Berlaku sampai {{ $offer->expiry_date->format('d/m/Y') }}</p>
                            @endif
                            <ul class="mt-4 min-h-24 space-y-1.5 text-xs leading-relaxed text-slate-600">
                                @foreach ($offer->detailLines() as $detail)
                                    <li class="flex gap-2">
                                        <span class="mt-1.5 h-1.5 w-1.5 shrink-0 rounded-full bg-emerald-600" aria-hidden="true"></span>
                                        <span>{{ $detail }}</span>
                                    </li>
                                @endforeach
                            </ul>
                            <a
                                href="https://wa.me/?text={{ rawurlencode('Halo The Forest Island, saya ingin memesan '.$offer->title.'.') }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="mt-5 inline-flex w-full items-center justify-center rounded-xl bg-[#123f30] py-2.5 text-xs font-semibold text-white transition hover:bg-emerald-800"
                            >
                                Pesan via WhatsApp
                            </a>
                        </div>
                    </article>
                @empty
                    <p class="rounded-2xl border border-slate-200 bg-white p-8 text-center text-sm text-slate-600 sm:col-span-2 lg:col-span-3">
                        Informasi tiket dan promo akan segera tersedia. Silakan hubungi kami untuk detail lebih lanjut.
                    </p>
                @endforelse
            </div>

            <aside class="mt-12 flex flex-col items-start justify-between gap-6 rounded-2xl bg-[#123f30] px-6 py-8 text-white sm:px-10 sm:py-10 md:flex-row md:items-center">
                <div>
                    <h2 class="text-2xl font-bold tracking-tight sm:text-3xl">Rencanakan Acara Anda Tanpa Ribet</h2>
                    <p class="mt-2 max-w-lg text-xs text-emerald-100/80 sm:text-sm">Hubungi kami untuk informasi tiket, promo, dan reservasi acara.</p>
                </div>
                <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-xl bg-emerald-500 px-5 py-3 text-xs font-bold text-white transition hover:bg-emerald-400">
                    Hubungi Kami
                </a>
            </aside>
        </div>
    </section>
@endsection
