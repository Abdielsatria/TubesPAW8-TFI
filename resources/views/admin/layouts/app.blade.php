<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#f6f7f6">
    <meta name="description" content="Dasbor pengelolaan The Forest Island Purwokerto.">
    <title>@yield('title', 'Admin CMS | The Forest Island Purwokerto')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white font-sans text-slate-800 antialiased">
    <div class="min-h-screen lg:pl-56">
        <aside class="flex w-full flex-col border-b border-[#e3e8e4] bg-white px-4 py-4 sm:px-6 lg:fixed lg:inset-y-0 lg:left-0 lg:w-56 lg:border-b-0 lg:border-r lg:px-4 lg:py-4">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3" aria-label="The Forest Island Purwokerto CMS, dashboard">
                <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-emerald-50 text-[#153B2B]">
                    <img src="{{ asset('images/tfi/logo-forest-island.png') }}" alt="" class="h-full w-full rounded-lg object-contain">
                </span>
                <span class="leading-tight">
                    <span class="block text-xs font-bold tracking-tight text-[#153B2B]">The Forest Island</span>
                    <span class="mt-0.5 block text-[9px] font-medium text-slate-500">PURWOKERTO CMS</span>
                </span>
            </a>

            <nav aria-label="Navigasi admin" class="mt-6 grid grid-cols-2 gap-4 lg:mt-8 lg:flex lg:flex-col lg:gap-4">
                <div>
                    <p class="mb-1.5 px-2 text-[9px] font-medium tracking-wide text-slate-500">UTAMA</p>
                    <a href="{{ route('admin.dashboard') }}" @class([
                        'flex items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium transition',
                        'bg-[#153B2B] text-white shadow-sm' => request()->routeIs('admin.dashboard'),
                        'text-slate-600 hover:bg-white hover:text-[#153B2B]' => ! request()->routeIs('admin.dashboard'),
                    ]) @if (request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0" fill="none" aria-hidden="true">
                            <rect x="4" y="4" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.7"/>
                            <rect x="13" y="4" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.7"/>
                            <rect x="4" y="13" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.7"/>
                            <rect x="13" y="13" width="7" height="7" rx="1" stroke="currentColor" stroke-width="1.7"/>
                        </svg>
                        Dashboard
                    </a>
                </div>

                <div>
                    <p class="mb-1.5 flex items-center justify-between gap-2 px-2 text-[9px] font-medium tracking-wide text-slate-500">
                        KONTEN WEB
                        <span class="rounded-full bg-emerald-100 px-1.5 py-0.5 text-[8px] font-semibold normal-case tracking-normal text-emerald-700">Modular</span>
                    </p>
                    <div class="space-y-1">
                        <a href="{{ route('admin.tiket-promo') }}" @class([
                            'flex items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium transition',
                            'bg-[#153B2B] text-white shadow-sm' => request()->routeIs('admin.tiket-promo*'),
                            'text-slate-600 hover:bg-white hover:text-[#153B2B]' => ! request()->routeIs('admin.tiket-promo*'),
                        ]) @if (request()->routeIs('admin.tiket-promo*')) aria-current="page" @endif>
                            <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0" fill="none" aria-hidden="true">
                                <path d="M4 7.5A2.5 2.5 0 0 0 6.5 5h11A2.5 2.5 0 0 0 20 7.5v2a2.5 2.5 0 0 0 0 5v2a2.5 2.5 0 0 0-2.5 2.5h-11A2.5 2.5 0 0 0 4 16.5v-2a2.5 2.5 0 0 0 0-5v-2Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                                <path d="M12 8v2m0 4v2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                            </svg>
                            Tiket &amp; Promo
                        </a>
                        <a href="{{ route('admin.galeri.index') }}" @class([
                            'flex items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium transition',
                            'bg-[#153B2B] text-white shadow-sm' => request()->routeIs('admin.galeri.*'),
                            'text-slate-600 hover:bg-white hover:text-[#153B2B]' => ! request()->routeIs('admin.galeri.*'),
                        ]) @if (request()->routeIs('admin.galeri.*')) aria-current="page" @endif>
                            <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0" fill="none" aria-hidden="true">
                                <rect x="4" y="4" width="16" height="16" rx="2" stroke="currentColor" stroke-width="1.6"/>
                                <circle cx="9" cy="9" r="1.5" stroke="currentColor" stroke-width="1.6"/>
                                <path d="m5 17 4-4 3 3 3-4 4 5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                            Galeri Foto
                        </a>
                    </div>
                </div>

                <div>
                    <p class="mb-1.5 px-2 text-[9px] font-medium tracking-wide text-slate-500">OPERASIONAL</p>
                    <a href="{{ route('admin.wahana') }}" @class([
                        'flex items-center gap-2 rounded-lg px-2.5 py-2 text-xs font-medium transition',
                        'bg-[#153B2B] text-white shadow-sm' => request()->routeIs('admin.wahana*'),
                        'text-slate-600 hover:bg-white hover:text-[#153B2B]' => ! request()->routeIs('admin.wahana*'),
                    ]) @if (request()->routeIs('admin.wahana*')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0" fill="none" aria-hidden="true">
                            <path d="M4 15c1.7 0 1.7-1.5 3.4-1.5s1.7 1.5 3.4 1.5 1.7-1.5 3.4-1.5 1.7 1.5 3.4 1.5 1.7-1.5 3.4-1.5M4 19c1.7 0 1.7-1.5 3.4-1.5s1.7 1.5 3.4 1.5 1.7-1.5 3.4-1.5 1.7 1.5 3.4 1.5 1.7-1.5 3.4-1.5M12 4v5m0 0L9.5 6.5M12 9l2.5-2.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Wahana &amp; Fasilitas
                    </a>
                </div>
            </nav>

            <div class="mt-5 flex items-center justify-between gap-2 rounded-xl border border-slate-100 bg-white px-2.5 py-2 lg:mt-auto">
                <div class="flex min-w-0 items-center gap-2">
                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-[#153B2B] text-white">
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" aria-hidden="true">
                            <circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.6"/>
                            <path d="M5 20c.5-3.5 2.8-5.5 7-5.5s6.5 2 7 5.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                        </svg>
                    </span>
                    <span class="min-w-0 leading-tight">
                        <span class="block truncate text-[10px] font-semibold text-slate-800">Admin Wisata</span>
                        <span class="mt-0.5 block text-[9px] text-emerald-700">Online</span>
                    </span>
                </div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" aria-label="Log Out" class="flex h-7 w-7 items-center justify-center rounded-lg text-slate-500 transition hover:bg-slate-100 hover:text-[#153B2B]">
                        <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" aria-hidden="true">
                            <path d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                            <path d="m18 15 3-3m0 0-3-3m3 3H9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        <span class="sr-only">Log Out</span>
                    </button>
                </form>
            </div>
        </aside>

        <main class="min-h-screen bg-[#F6F7F6]">
            @yield('content')
        </main>
    </div>
    @stack('scripts')
</body>
</html>
