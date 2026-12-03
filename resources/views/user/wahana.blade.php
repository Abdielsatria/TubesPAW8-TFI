@extends('layouts.app')

@section('title', 'Wahana & Fasilitas | The Forest Island Purwokerto')

@section('content')
    <section class="bg-[#fbfcf8] px-5 py-14 sm:px-8 sm:py-16">
        <div class="mx-auto max-w-6xl">
            <header class="text-center">
                <h1 class="text-3xl font-bold tracking-tight text-emerald-950 sm:text-4xl">Alasan Kamu Harus Berkunjung</h1>
                <p class="mt-2 text-sm text-slate-600 sm:text-base">Jelajahi berbagai keseruan dan fasilitas favorit di sini.</p>
            </header>

            <div class="mt-10 grid grid-cols-1 gap-6 sm:mt-12 lg:grid-cols-2">
                @forelse ($attractions as $attraction)
                    <article class="flex flex-col items-start gap-5 rounded-2xl border border-slate-200/70 bg-white p-5 shadow-xs transition hover:-translate-y-0.5 hover:shadow-sm sm:flex-row sm:items-center">
                        <img src="{{ $attraction->imageUrl() }}" alt="{{ $attraction->title }}" class="h-44 w-full shrink-0 rounded-xl bg-emerald-100 object-cover sm:h-40 sm:w-44">
                        <div class="flex-1">
                            <h2 class="text-lg font-bold text-emerald-950">{{ $attraction->title }}</h2>
                            <p class="mt-1 text-[11px] font-bold tracking-wider text-emerald-800">{{ $attraction->tagline }}</p>
                            <p class="mt-2 text-xs leading-relaxed text-slate-600 sm:text-sm">{{ $attraction->description }}</p>
                            <div class="mt-4 flex flex-wrap gap-2 text-[11px] font-medium text-slate-500">
                                @foreach ($attraction->tags as $tag)
                                    <span class="rounded-full bg-emerald-50 px-2.5 py-1">{{ $tag }}</span>
                                @endforeach
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="rounded-2xl border border-slate-200 bg-white p-8 text-center text-sm text-slate-600 lg:col-span-2">
                        Informasi wahana akan segera tersedia. Silakan hubungi kami untuk detail lebih lanjut.
                    </p>
                @endforelse
            </div>
        </div>
    </section>
@endsection
