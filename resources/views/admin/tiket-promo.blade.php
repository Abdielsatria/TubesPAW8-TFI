@extends('admin.layouts.app')

@section('title', 'Kelola Tiket & Promo | Admin CMS')

@section('content')
    <section class="min-h-screen px-4 py-6 sm:px-6 sm:py-8 lg:px-8" aria-labelledby="ticket-promo-title">
        <div class="mx-auto max-w-7xl">
            @if (session('success'))
                <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 id="ticket-promo-title" class="text-2xl font-bold tracking-tight text-[#153B2B] sm:text-3xl">Kelola Tiket &amp; Promo Wisata</h1>
                    <p class="mt-1.5 max-w-2xl text-xs leading-5 text-slate-600 sm:text-sm">
                        Atur paket tiket, sewa aula, add-on fasilitas, dan promo yang ditampilkan di website.
                    </p>
                </div>
                <a href="{{ route('admin.tiket-promo.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 self-start rounded-full bg-[#003b2a] px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-900 sm:self-center">
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" aria-hidden="true">
                        <circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.6"/>
                        <path d="M12 8v8m-4-4h8" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                    </svg>
                    Tambah Paket Baru
                </a>
            </header>

            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5">
                @forelse ($offers as $offer)
                    <article class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm">
                        <div class="relative h-36 overflow-hidden bg-emerald-900 sm:h-32">
                            <img src="{{ $offer->imageUrl() }}" alt="{{ $offer->title }}" class="h-full w-full object-cover">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#09261c]/90 via-[#09261c]/20 to-transparent"></div>
                            <span class="absolute left-3 top-3 rounded-full bg-emerald-300 px-2.5 py-1 text-[9px] font-bold text-emerald-950">{{ $offer->subtitle }}</span>
                            <div class="absolute bottom-3 left-3 right-3">
                                <h2 class="text-base font-bold leading-tight text-white">{{ $offer->title }}</h2>
                            </div>
                            <div class="absolute bottom-3 right-3 flex gap-1.5">
                                <a href="{{ route('admin.tiket-promo.edit', $offer) }}" aria-label="Edit {{ $offer->title }}" class="flex h-7 w-7 items-center justify-center rounded-md bg-white text-slate-700 shadow-sm transition hover:bg-emerald-50">
                                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" aria-hidden="true">
                                        <path d="m14 5 5 5M4 20l4.5-1 10.1-10.1a2.1 2.1 0 0 0-3-3L5.5 16 4 20Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </a>
                                <form method="POST" action="{{ route('admin.tiket-promo.destroy', $offer) }}" onsubmit="return confirm('Hapus paket ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" aria-label="Hapus {{ $offer->title }}" class="flex h-7 w-7 items-center justify-center rounded-md bg-white text-red-600 shadow-sm transition hover:bg-red-50">
                                        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" aria-hidden="true">
                                            <path d="M4 7h16m-10 4v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="space-y-3 p-3.5">
                            <div class="flex items-center justify-between gap-2 rounded-lg bg-[#f1f3f1] px-2.5 py-2">
                                <span class="text-[10px] font-semibold text-slate-800">{{ $offer->price }}</span>
                                <span class="shrink-0 text-[9px] text-slate-500">{{ $offer->unit }}</span>
                            </div>
                            @if ($offer->expiry_date)
                                <p class="text-right text-[9px] text-slate-500">Berlaku sampai {{ $offer->expiry_date->format('d/m/Y') }}</p>
                            @endif
                            <div>
                                <p class="mb-1 text-[9px] font-medium text-slate-500">Rincian Fasilitas / Syarat &amp; Ketentuan</p>
                                <ul class="space-y-0.5 rounded-lg bg-[#f1f3f1] px-2.5 py-2 text-[10px] leading-4 text-slate-700">
                                    @foreach ($offer->detailLines() as $detail)
                                        <li class="flex gap-1.5">
                                            <svg viewBox="0 0 16 16" class="mt-0.5 h-3 w-3 shrink-0 text-emerald-800" fill="none" aria-hidden="true">
                                                <path d="m3 8 3 3 7-7" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                            <span>{{ $detail }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center sm:col-span-2">
                        <h2 class="text-base font-semibold text-slate-800">Belum ada paket tiket atau promo</h2>
                        <p class="mt-1 text-sm text-slate-500">Tambahkan paket pertama agar dapat ditampilkan di website.</p>
                        <a href="{{ route('admin.tiket-promo.create') }}" class="mt-4 inline-flex rounded-full bg-[#153B2B] px-4 py-2.5 text-sm font-semibold text-white">Tambah Paket</a>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
