@extends('admin.layouts.app')

@section('title', 'Dashboard Admin | The Forest Island Purwokerto')

@section('content')
    <section class="p-4 sm:p-6 lg:p-8" aria-labelledby="dashboard-welcome-title">
        <div class="flex min-h-[305px] items-center rounded-2xl bg-gradient-to-br from-[#133A2A] to-[#1D4D38] px-6 py-10 shadow-lg shadow-emerald-950/10 sm:px-10 lg:px-14">
            <div class="max-w-4xl">
                <div class="inline-flex flex-wrap items-center gap-2 rounded-full bg-white/10 px-3 py-2 text-xs font-medium text-emerald-100">
                    <svg viewBox="0 0 24 24" class="h-4 w-4 text-emerald-300" fill="none" aria-hidden="true">
                        <rect x="4" y="6" width="16" height="14" rx="2" stroke="currentColor" stroke-width="1.6"/>
                        <path d="M8 4v4m8-4v4M4 10h16" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                    </svg>
                    <span>{{ now()->locale('id')->translatedFormat('l, j F Y') }}</span>
                    <span class="text-white/40" aria-hidden="true">•</span>
                    <span class="inline-flex items-center gap-1.5 font-semibold text-emerald-300">
                        <span aria-hidden="true">•</span>
                        Sistem Aktif
                    </span>
                </div>

                <h1 id="dashboard-welcome-title" class="mt-5 max-w-3xl text-3xl font-bold leading-tight tracking-tight text-white sm:text-4xl">
                    Selamat Datang di Panel Kelola The Forest Island
                </h1>
                <p class="mt-3 max-w-3xl text-base leading-7 text-emerald-100/75 sm:text-lg">
                    Kelola seluruh konten website wisata alam, paket tiket rekreasi, serta galeri suasana alam terbuka dengan teratur, cepat, dan efisien.
                </p>
            </div>
        </div>
    </section>
@endsection
