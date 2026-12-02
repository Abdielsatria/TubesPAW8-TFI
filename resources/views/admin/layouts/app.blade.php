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
    <div class="min-h-screen lg:pl-[280px]">
        <aside class="flex w-full flex-col border-b border-[#e3e8e4] bg-[#F6F7F6] px-4 py-4 sm:px-6 lg:fixed lg:inset-y-0 lg:left-0 lg:w-[280px] lg:border-b-0 lg:border-r lg:px-5 lg:py-6">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3" aria-label="The Forest Island Purwokerto CMS, dashboard">
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-emerald-50 text-[#153B2B]">
                    <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" aria-hidden="true">
                        <path d="M12 21V10m0 7c-5.5 0-8-3.2-8-7 4.7 0 7.3 2 8 5m0-2c0-4.5 2.8-7 7-7 0 3.8-2.2 7-7 8Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M7 21h10" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                    </svg>
                </span>
                <span class="leading-tight">
                    <span class="block text-sm font-bold tracking-tight text-[#153B2B]">The Forest Island</span>
                    <span class="mt-0.5 block text-[10px] font-semibold tracking-[0.16em] text-slate-500">PURWOKERTO CMS</span>
                </span>
            </a>

            <nav aria-label="Navigasi admin" class="mt-6 grid grid-cols-2 gap-4 lg:mt-10 lg:flex lg:flex-col lg:gap-6">
                <div>
                    <p class="mb-2 px-2 text-[10px] font-bold tracking-[0.12em] text-slate-500">UTAMA</p>
                    <a href="{{ route('admin.dashboard') }}" @class([
                        'flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium transition',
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
                    <p class="mb-2 px-2 text-[10px] font-bold tracking-[0.12em] text-slate-500">KONTEN WEB</p>
                    <div class="space-y-1">
                        <a href="{{ route('admin.tiket-promo') }}" @class([
                            'flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium transition',
                            'bg-[#153B2B] text-white shadow-sm' => request()->routeIs('admin.tiket-promo'),
                            'text-slate-600 hover:bg-white hover:text-[#153B2B]' => ! request()->routeIs('admin.tiket-promo'),
                        ]) @if (request()->routeIs('admin.tiket-promo')) aria-current="page" @endif>
                            <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0" fill="none" aria-hidden="true">
                                <path d="M4 7.5A2.5 2.5 0 0 0 6.5 5h11A2.5 2.5 0 0 0 20 7.5v2a2.5 2.5 0 0 0 0 5v2a2.5 2.5 0 0 0-2.5 2.5h-11A2.5 2.5 0 0 0 4 16.5v-2a2.5 2.5 0 0 0 0-5v-2Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                                <path d="M12 8v2m0 4v2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                            </svg>
                            Tiket &amp; Promo
                        </a>
                        <a href="{{ route('admin.galeri.index') }}" @class([
                            'flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium transition',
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
                    <p class="mb-2 px-2 text-[10px] font-bold tracking-[0.12em] text-slate-500">OPERASIONAL</p>
                    <a href="{{ route('admin.wahana') }}" @class([
                        'flex items-center gap-2.5 rounded-lg px-3 py-2.5 text-sm font-medium transition',
                        'bg-[#153B2B] text-white shadow-sm' => request()->routeIs('admin.wahana'),
                        'text-slate-600 hover:bg-white hover:text-[#153B2B]' => ! request()->routeIs('admin.wahana'),
                    ]) @if (request()->routeIs('admin.wahana')) aria-current="page" @endif>
                        <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0" fill="none" aria-hidden="true">
                            <path d="M4 15c1.7 0 1.7-1.5 3.4-1.5s1.7 1.5 3.4 1.5 1.7-1.5 3.4-1.5 1.7 1.5 3.4 1.5 1.7-1.5 3.4-1.5M4 19c1.7 0 1.7-1.5 3.4-1.5s1.7 1.5 3.4 1.5 1.7-1.5 3.4-1.5 1.7 1.5 3.4 1.5 1.7-1.5 3.4-1.5M12 4v5m0 0L9.5 6.5M12 9l2.5-2.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                        Wahana &amp; Fasilitas
                    </a>
                </div>
            </nav>

            <form method="POST" action="{{ route('admin.logout') }}" class="mt-5 lg:mt-auto">
                @csrf
                <button type="submit" class="flex w-full items-center gap-2.5 rounded-xl bg-red-50 px-3 py-3 text-sm font-semibold text-red-600 transition hover:bg-red-100">
                    <svg viewBox="0 0 24 24" class="h-5 w-5 shrink-0" fill="none" aria-hidden="true">
                        <path d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="m18 15 3-3m0 0-3-3m3 3H9" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Log Out
                </button>
            </form>
        </aside>

        <div>
            <header class="sticky top-0 z-30 flex min-h-16 items-center justify-between gap-4 border-b border-slate-200 bg-white px-4 sm:px-6 lg:px-8">
                <div class="flex min-w-0 items-center gap-2 text-sm">
                    <svg viewBox="0 0 24 24" class="h-4 w-4 shrink-0 text-slate-500" fill="none" aria-hidden="true">
                        <rect x="4" y="4" width="6" height="6" rx="1" fill="currentColor"/>
                        <rect x="13" y="4" width="6" height="6" rx="1" fill="currentColor"/>
                        <rect x="4" y="13" width="6" height="6" rx="1" fill="currentColor"/>
                        <rect x="13" y="13" width="6" height="6" rx="1" fill="currentColor"/>
                    </svg>
                    <span class="shrink-0 text-slate-500">CMS</span>
                    <span class="shrink-0 text-slate-400">&gt;</span>
                    <span class="truncate font-semibold text-slate-800">The Forest Island Purwokerto</span>
                </div>

                <div class="flex shrink-0 items-center gap-3 sm:gap-5">
                    <span class="hidden items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-medium text-slate-600 sm:inline-flex">
                        <span class="h-2 w-2 rounded-full bg-emerald-600"></span>
                        Sistem Aktif
                    </span>
                    <span class="hidden h-8 w-px bg-slate-200 sm:block" aria-hidden="true"></span>
                    <div class="text-right leading-tight">
                        <p class="text-xs font-semibold text-slate-800 sm:text-sm">Admin Wisata</p>
                        <p class="mt-0.5 text-[10px] text-slate-500 sm:text-xs">Super Administrator</p>
                    </div>
                    <span class="flex h-9 w-9 items-center justify-center rounded-full bg-[#153B2B] text-white">
                        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" aria-hidden="true">
                            <circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.6"/>
                            <path d="M5 20c.5-3.5 2.8-5.5 7-5.5s6.5 2 7 5.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                        </svg>
                    </span>
                </div>
            </header>

            <main class="min-h-[calc(100vh-4rem)] bg-white">
                @yield('content')
            </main>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
