<footer class="bg-[#123f30] text-white">
    <div class="mx-auto grid max-w-7xl gap-9 px-5 py-10 sm:px-8 sm:py-12 md:grid-cols-2 lg:grid-cols-[1.25fr_1fr_1.15fr_1.35fr] lg:gap-10">
        <div>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                <span class="flex h-9 w-9 items-center justify-center rounded-full bg-white text-emerald-800">
                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" aria-hidden="true">
                        <path d="M12 21V10m0 7c-5.5 0-8-3.2-8-7 4.7 0 7.3 2 8 5m0-2c0-4.5 2.8-7 7-7 0 3.8-2.2 7-7 8Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                        <path d="M7 21h10" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                    </svg>
                </span>
                <span class="text-sm font-bold tracking-tight">The Forest Island</span>
            </a>
            <p class="mt-4 max-w-xs text-[11px] leading-5 text-emerald-50/75">
                Destinasi wisata kolam renang alami bernuansa pegunungan dengan pemandangan hutan yang asri dan memukau.
            </p>
            <p class="mt-4 flex items-start gap-2 text-[10px] leading-4 text-emerald-50">
                <span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-emerald-400"></span>
                <span>Senin - Minggu: 07.00 - 16.00<br>Jumat Tutup</span>
            </p>
        </div>

        <div>
            <h2 class="text-[10px] font-bold tracking-[0.14em] text-white">TAUTAN CEPAT</h2>
            <ul class="mt-4 space-y-2 text-[10px] text-emerald-50/80">
                <li><a href="{{ route('home') }}#beranda" class="transition hover:text-white">Beranda</a></li>
                <li><a href="{{ route('wahana') }}" class="transition hover:text-white">Wahana &amp; Fasilitas</a></li>
                <li><a href="{{ route('home') }}#promo" class="transition hover:text-white">Promo Tiket</a></li>
                <li><a href="{{ route('home') }}#lokasi" class="transition hover:text-white">Lokasi &amp; Jam Buka</a></li>
                <li><a href="{{ route('home') }}#galeri" class="transition hover:text-white">Galeri</a></li>
            </ul>
        </div>

        <div>
            <h2 class="text-[10px] font-bold tracking-[0.14em] text-white">SOSIAL MEDIA</h2>
            <ul class="mt-4 space-y-3 text-[10px] text-emerald-50/80">
                <li>
                    <a href="https://www.instagram.com/theforestisland/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 transition hover:text-white">
                        <svg viewBox="0 0 20 20" class="h-3.5 w-3.5" fill="none" aria-hidden="true"><rect x="3" y="3" width="14" height="14" rx="4" stroke="currentColor" stroke-width="1.5"/><circle cx="10" cy="10" r="3" stroke="currentColor" stroke-width="1.5"/><circle cx="14.5" cy="5.8" r=".8" fill="currentColor"/></svg>
                        Instagram @theforestisland
                    </a>
                </li>
                <li>
                    <a href="https://www.tiktok.com/@the_forest_island" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 transition hover:text-white">
                        <svg viewBox="0 0 20 20" class="h-3.5 w-3.5" fill="none" aria-hidden="true"><path d="M11 3h3c.2 1.8 1.2 2.8 3 3v3c-1.2 0-2.3-.4-3-1v5.2a4.2 4.2 0 1 1-4.2-4.2c.4 0 .8 0 1.2.2v3.2a1.2 1.2 0 1 0 0 .8V3Z" fill="currentColor"/></svg>
                        TikTok @the_forest_island
                    </a>
                </li>
            </ul>
        </div>

        <div>
            <h2 class="text-[10px] font-bold tracking-[0.14em] text-white">ALAMAT &amp; RESERVASI</h2>
            <p class="mt-4 text-[10px] leading-[1.65] text-emerald-50/80">
                Jl. Raya Baturaden No.Km. 6, Dusun I Pandak, Pandak, Kec. Baturaden, Kabupaten Banyumas, Jawa Tengah 53151.
            </p>
            <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener noreferrer" class="mt-4 inline-flex min-h-9 items-center gap-2 rounded-full bg-emerald-500 px-3.5 text-[9px] font-bold tracking-wide text-white transition hover:bg-emerald-400">
                <svg viewBox="0 0 24 24" class="h-3.5 w-3.5" fill="none" aria-hidden="true"><path d="M20 11.5a8.4 8.4 0 0 1-12.4 7.4L4 20l1.2-3.4A8.4 8.4 0 1 1 20 11.5Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M9 8.5c.3-.5.6-.5 1-.5l.8 1.8-.8.9c.7 1.3 1.7 2.2 3 2.8l.8-.9 1.8.8c0 .4-.1.8-.5 1-1 .6-2.4.2-4.1-.8-1.6-1-2.8-2.4-3-3.6-.1-.6.3-1.2 1-1.5Z" fill="currentColor"/></svg>
                HUBUNGI KAMI VIA WHATSAPP
            </a>
        </div>
    </div>

    <div class="mx-auto max-w-7xl border-t border-white/10 px-5 py-5 text-center sm:px-8">
        <p class="text-[9px] text-emerald-50/50">© {{ date('Y') }} TheForestIsland. Seluruh Hak Cipta Dilindungi.</p>
    </div>
</footer>
