@extends('admin.layouts.app')

@section('title', 'Kelola Wahana & Fasilitas | Admin CMS')

@section('content')
    <section class="min-h-screen px-4 py-6 sm:px-6 sm:py-8 lg:px-8" aria-labelledby="attractions-title">
        <div class="mx-auto max-w-7xl">
            @if (session('success'))
                <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <header class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 id="attractions-title" class="text-2xl font-bold tracking-tight text-[#153B2B] sm:text-3xl">Kelola Wahana &amp; Fasilitas</h1>
                    <p class="mt-1.5 max-w-2xl text-xs leading-5 text-slate-600 sm:text-sm">
                        Atur foto, deskripsi daya tarik, highlight keunggulan, dan tag fasilitas yang tampil pada website.
                    </p>
                </div>
                <div class="flex flex-wrap items-center gap-2 self-start sm:self-center">
                    <a href="{{ route('wahana') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#e7e9e7] px-3.5 py-2.5 text-[11px] font-semibold text-slate-700 transition hover:bg-slate-200">
                        Lihat Tampilan di Website
                    </a>
                    <a href="{{ route('admin.wahana.create') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-[#003b2a] px-4 py-2.5 text-xs font-semibold text-white shadow-sm transition hover:bg-emerald-900">
                        <span aria-hidden="true">+</span> Tambah Wahana
                    </a>
                </div>
            </header>

            <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
                <h2 class="text-sm font-bold text-[#153B2B]">
                    {{ $attractions->count() }} Kartu Daya Tarik Utama
                    <span class="rounded-full bg-emerald-200 px-2 py-0.5 text-[9px] font-semibold text-emerald-800">{{ $attractions->count() }} Terdaftar</span>
                </h2>
                <p class="text-[10px] text-slate-600">Urutan otomatis tersinkron ke beranda</p>
            </div>

            <div class="mt-4 grid grid-cols-1 gap-4 sm:grid-cols-2 sm:gap-5">
                @forelse ($attractions as $attraction)
                    <article class="rounded-2xl border border-slate-200/80 bg-white p-3.5 shadow-sm sm:p-4">
                        <div class="flex items-center justify-between gap-3">
                            <h3 class="flex items-center gap-2 text-xs font-bold text-[#153B2B]">
                                <span class="flex h-5 w-5 items-center justify-center rounded-full bg-[#153B2B] text-[9px] text-white">{{ $loop->iteration }}</span>
                                {{ $attraction->title }}
                            </h3>
                            <div class="flex shrink-0 gap-1.5">
                                <a href="{{ route('admin.wahana.edit', $attraction) }}" aria-label="Edit {{ $attraction->title }}" class="flex h-7 w-7 items-center justify-center rounded-md bg-[#f1f3f1] text-slate-700 transition hover:bg-emerald-50">
                                    <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" aria-hidden="true">
                                        <path d="m14 5 5 5M4 20l4.5-1 10.1-10.1a2.1 2.1 0 0 0-3-3L5.5 16 4 20Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </a>
                                <form method="POST" action="{{ route('admin.wahana.destroy', $attraction) }}" onsubmit="return confirm('Hapus wahana ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" aria-label="Hapus {{ $attraction->title }}" class="flex h-7 w-7 items-center justify-center rounded-md bg-[#f1f3f1] text-red-600 transition hover:bg-red-50">
                                        <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" aria-hidden="true">
                                            <path d="M4 7h16m-10 4v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </button>
                                </form>
                            </div>
                        </div>

                        <div class="mt-3 grid grid-cols-[minmax(0,1fr)_minmax(0,1fr)] gap-3">
                            <div class="relative aspect-[4/3] overflow-hidden rounded-xl bg-emerald-100">
                                <img src="{{ $attraction->imageUrl() }}" alt="{{ $attraction->title }}" class="h-full w-full object-cover">
                                <span class="absolute bottom-1.5 left-1.5 rounded bg-slate-950/60 px-1.5 py-0.5 text-[8px] font-medium text-white">Foto Utama</span>
                            </div>
                            <div class="flex min-w-0 flex-col">
                                <p class="text-[9px] font-medium text-slate-500">Tagline Highlight</p>
                                <p class="mt-1 rounded-lg bg-[#f1f3f1] px-2 py-1.5 text-[9px] font-bold text-emerald-800">{{ $attraction->tagline }}</p>
                                <p class="mt-2 text-[9px] font-medium text-slate-500">Deskripsi Singkat</p>
                                <p class="mt-1 line-clamp-4 text-[10px] leading-4 text-slate-600">{{ $attraction->description }}</p>
                            </div>
                        </div>

                        <div class="mt-3">
                            <p class="mb-1 text-[9px] font-medium text-slate-500">Tag Fasilitas Sekitar</p>
                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($attraction->tags as $tag)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-[#f1f3f1] px-2 py-1 text-[9px] font-medium text-slate-700">
                                        <span class="h-1.5 w-1.5 rounded-full bg-emerald-700" aria-hidden="true"></span>{{ $tag }}
                                    </span>
                                @endforeach
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center sm:col-span-2">
                        <h2 class="text-base font-semibold text-slate-800">Belum ada wahana</h2>
                        <p class="mt-1 text-sm text-slate-500">Tambahkan wahana pertama untuk ditampilkan di website.</p>
                        <a href="{{ route('admin.wahana.create') }}" class="mt-4 inline-flex rounded-full bg-[#153B2B] px-4 py-2.5 text-sm font-semibold text-white">Tambah Wahana</a>
                    </div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
