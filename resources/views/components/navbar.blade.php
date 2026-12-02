<header class="sticky top-0 z-50 border-b border-emerald-100/80 bg-white/95 backdrop-blur">
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-5 py-3.5 sm:px-8" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2.5" aria-label="The Forest Island Purwokerto, beranda">
            <span class="flex h-10 w-10 items-center justify-center rounded-full border border-emerald-100 bg-emerald-50 text-emerald-800">
                <svg viewBox="0 0 24 24" class="h-6 w-6" fill="none" aria-hidden="true">
                    <path d="M12 21V10m0 7c-5.5 0-8-3.2-8-7 4.7 0 7.3 2 8 5m0-2c0-4.5 2.8-7 7-7 0 3.8-2.2 7-7 8Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M7 21h10" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                </svg>
            </span>
            <span class="leading-tight">
                <span class="block text-sm font-bold tracking-tight text-emerald-950 sm:text-base">The Forest Island</span>
                <span class="block text-[9px] font-semibold tracking-[0.18em] text-slate-500">PURWOKERTO</span>
            </span>
        </a>

        <div class="hidden items-center gap-7 md:flex">
            <a href="{{ route('home') }}#beranda" class="text-xs font-medium text-slate-700 transition hover:text-emerald-700">Beranda</a>
            <a href="{{ route('wahana') }}" class="text-xs font-medium text-slate-700 transition hover:text-emerald-700">Wahana &amp; Fasilitas</a>
            <a href="{{ route('promo') }}" @class(['text-xs transition hover:text-emerald-700', 'font-semibold text-emerald-800' => request()->routeIs('promo'), 'font-medium text-slate-700' => ! request()->routeIs('promo')]) @if (request()->routeIs('promo')) aria-current="page" @endif>Promo</a>
            <a href="{{ route('galeri') }}" @class(['text-xs transition hover:text-emerald-700', 'font-semibold text-emerald-800' => request()->routeIs('galeri'), 'font-medium text-slate-700' => ! request()->routeIs('galeri')]) @if (request()->routeIs('galeri')) aria-current="page" @endif>Galeri</a>
            <a href="{{ route('home') }}#lokasi" class="text-xs font-medium text-slate-700 transition hover:text-emerald-700">Lokasi &amp; Jam Buka</a>
        </div>

        <div class="hidden items-center gap-2 md:flex">
            <a href="{{ Route::has('admin.login') ? route('admin.login') : url('/admin/login') }}" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-900">
                <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" aria-hidden="true">
                    <path d="M8 10V7a4 4 0 1 1 8 0v3M6 10h12v10H6zM12 14v2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Login Admin
            </a>
            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-emerald-500 px-4 py-2.5 text-[10px] font-bold tracking-wide text-white shadow-sm transition hover:bg-emerald-600">
                <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" aria-hidden="true">
                    <path d="M20 11.5a8.4 8.4 0 0 1-12.4 7.4L4 20l1.2-3.4A8.4 8.4 0 1 1 20 11.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                    <path d="M9 8.5c.3-.5.6-.5 1-.5l.8 1.8-.8.9c.7 1.3 1.7 2.2 3 2.8l.8-.9 1.8.8c0 .4-.1.8-.5 1-1 .6-2.4.2-4.1-.8-1.6-1-2.8-2.4-3-3.6-.1-.6.3-1.2 1-1.5Z" fill="currentColor"/>
                </svg>
                HUBUNGI KAMI
            </a>
        </div>

        <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-lg border border-slate-200 text-emerald-900 transition hover:bg-emerald-50 md:hidden" data-menu-toggle aria-controls="mobile-menu" aria-expanded="false" aria-label="Buka menu navigasi">
            <svg data-menu-open-icon viewBox="0 0 24 24" class="h-5 w-5" fill="none" aria-hidden="true">
                <path d="M4 6h16M4 12h16M4 18h16" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
            <svg data-menu-close-icon viewBox="0 0 24 24" class="hidden h-5 w-5" fill="none" aria-hidden="true">
                <path d="m6 6 12 12M18 6 6 18" stroke="currentColor" stroke-width="1.8" stroke-linecap="round"/>
            </svg>
        </button>
    </nav>

    <div id="mobile-menu" class="hidden border-t border-slate-100 bg-white px-5 py-3 shadow-lg md:hidden">
        <div class="mx-auto flex max-w-7xl flex-col gap-1">
            <a href="{{ route('home') }}#beranda" class="rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-emerald-50">Beranda</a>
            <a href="{{ route('wahana') }}" class="rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-emerald-50">Wahana &amp; Fasilitas</a>
            <a href="{{ route('promo') }}" @class(['rounded-lg px-3 py-2.5 text-sm hover:bg-emerald-50', 'bg-emerald-50 font-semibold text-emerald-800' => request()->routeIs('promo'), 'font-medium text-slate-700' => ! request()->routeIs('promo')]) @if (request()->routeIs('promo')) aria-current="page" @endif>Promo</a>
            <a href="{{ route('galeri') }}" @class(['rounded-lg px-3 py-2.5 text-sm hover:bg-emerald-50', 'bg-emerald-50 font-semibold text-emerald-800' => request()->routeIs('galeri'), 'font-medium text-slate-700' => ! request()->routeIs('galeri')]) @if (request()->routeIs('galeri')) aria-current="page" @endif>Galeri</a>
            <a href="{{ route('home') }}#lokasi" class="rounded-lg px-3 py-2.5 text-sm font-medium text-slate-700 hover:bg-emerald-50">Lokasi &amp; Jam Buka</a>
            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex items-center justify-center gap-2 rounded-full bg-emerald-500 px-4 py-3 text-xs font-bold tracking-wide text-white">
                <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" aria-hidden="true">
                    <path d="M20 11.5a8.4 8.4 0 0 1-12.4 7.4L4 20l1.2-3.4A8.4 8.4 0 1 1 20 11.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                    <path d="M9 8.5c.3-.5.6-.5 1-.5l.8 1.8-.8.9c.7 1.3 1.7 2.2 3 2.8l.8-.9 1.8.8c0 .4-.1.8-.5 1-1 .6-2.4.2-4.1-.8-1.6-1-2.8-2.4-3-3.6-.1-.6.3-1.2 1-1.5Z" fill="currentColor"/>
                </svg>
                HUBUNGI KAMI
            </a>
            <a href="{{ Route::has('admin.login') ? route('admin.login') : url('/admin/login') }}" class="mt-2 inline-flex w-full items-center justify-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-3 text-xs font-semibold text-slate-700 transition hover:border-emerald-300 hover:bg-emerald-50 hover:text-emerald-900">
                <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" aria-hidden="true">
                    <path d="M8 10V7a4 4 0 1 1 8 0v3M6 10h12v10H6zM12 14v2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                Login Admin
            </a>
        </div>
    </div>
</header>
