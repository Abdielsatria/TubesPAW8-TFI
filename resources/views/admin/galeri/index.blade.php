@extends('admin.layouts.app')

@section('title', 'Kelola Galeri Foto | Admin CMS')

@section('content')
    <section class="min-h-[calc(100vh-4rem)] bg-[#F6F7F6] px-4 py-6 sm:px-6 sm:py-8 lg:px-8" aria-labelledby="gallery-index-title">
        <div class="mx-auto max-w-7xl">
            @if (session('success'))
                <div role="status" class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <header class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 id="gallery-index-title" class="text-2xl font-bold tracking-tight text-[#153B2B] sm:text-3xl">Kelola Galeri Foto Resort</h1>
                    <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-600">Atur foto suasana, urutan tampilan grid, dan deskripsi foto untuk pengunjung beranda web The Forest Island Purwokerto.</p>
                </div>
                <a href="{{ route('admin.galeri.create') }}" class="inline-flex shrink-0 items-center justify-center gap-2 rounded-xl bg-[#153B2B] px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-[#1d503b]">
                    <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" aria-hidden="true">
                        <path d="M4 5.5A1.5 1.5 0 0 1 5.5 4h9L20 9.5v9a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 18.5v-13Z" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"/>
                        <path d="M8 4v5h8V6m-4 11v-5m-2.5 2.5h5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                    Unggah Foto Baru
                </a>
            </header>

            <div class="mt-6 flex flex-col gap-4 rounded-2xl border border-[#e7ece8] bg-[#edf1ee] p-4 sm:flex-row sm:items-center sm:justify-between sm:px-5">
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-emerald-100 text-emerald-700">
                        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" aria-hidden="true">
                            <circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.7"/>
                            <path d="m8.5 12 2.3 2.3 4.7-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                        </svg>
                    </span>
                    <div>
                        <p class="text-sm font-bold text-slate-800"><span data-gallery-count>{{ count($galleries) }}</span> foto suasana resort aktif &amp; tampil di beranda website</p>
                        <p class="mt-0.5 text-xs text-slate-600">Seluruh foto akan otomatis tampil pada grid galeri pengunjung</p>
                    </div>
                </div>
                <a href="{{ route('galeri') }}" class="inline-flex shrink-0 items-center gap-1.5 text-sm font-semibold text-emerald-800 transition hover:text-emerald-950">
                    Lihat Web <span aria-hidden="true">↗</span>
                </a>
            </div>

            <p data-gallery-feedback role="status" aria-live="polite" class="sr-only"></p>

            <div class="mt-6 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ($galleries as $gallery)
                    <article data-gallery-card class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm transition hover:shadow-md">
                        <div class="relative aspect-[4/3] overflow-hidden bg-slate-200">
                            <img src="{{ $gallery->imageUrl() }}" alt="{{ $gallery->title }}" class="h-full w-full object-cover">
                            <div class="absolute right-3 top-3 flex gap-2">
                                <a href="{{ route('admin.galeri.edit', $gallery) }}" aria-label="Edit {{ $gallery->title }}" class="flex h-9 w-9 items-center justify-center rounded-lg bg-white text-slate-700 shadow-sm transition hover:bg-emerald-50 hover:text-[#153B2B]">
                                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" aria-hidden="true">
                                        <path d="m14 5 5 5M4 20l4.5-1 10.1-10.1a2.1 2.1 0 0 0-3-3L5.5 16 4 20Z" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </a>
                                <button type="button" data-delete-gallery data-gallery-title="{{ $gallery->title }}" aria-label="Hapus {{ $gallery->title }}" class="flex h-9 w-9 items-center justify-center rounded-lg bg-white text-red-600 shadow-sm transition hover:bg-red-50">
                                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" aria-hidden="true">
                                        <path d="M4 7h16m-10 4v6m4-6v6M6 7l1 14h10l1-14M9 7V4h6v3" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </button>
                            </div>
                            <div class="absolute inset-x-0 bottom-0 flex items-center justify-between bg-gradient-to-t from-slate-950/85 to-transparent px-3 pb-3 pt-8 text-[10px] font-medium text-white">
                                <span>Slot {{ str_pad((string) $gallery->position, 2, '0', STR_PAD_LEFT) }} &bull; Posisi {{ $gallery->position }}</span>
                                <svg viewBox="0 0 24 24" class="h-4 w-4 text-emerald-400" fill="none" aria-label="Aktif">
                                    <circle cx="12" cy="12" r="8.5" stroke="currentColor" stroke-width="1.7"/>
                                    <path d="m8.5 12 2.3 2.3 4.7-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        </div>
                        <div class="space-y-3 p-3.5">
                            <div>
                                <p class="mb-1 text-[10px] font-medium text-slate-500">Judul Foto</p>
                                <p class="rounded-lg bg-[#f1f3f1] px-2.5 py-2 text-xs font-semibold text-slate-800">{{ $gallery->title }}</p>
                            </div>
                            <div>
                                <p class="mb-1 text-[10px] font-medium text-slate-500">Sub-deskripsi (Caption)</p>
                                <p class="rounded-lg bg-[#f1f3f1] px-2.5 py-2 text-xs text-slate-700">{{ $gallery->caption }}</p>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.querySelectorAll('[data-delete-gallery]').forEach((button) => {
            button.addEventListener('click', () => {
                const title = button.dataset.galleryTitle;

                if (!window.confirm(`Hapus foto "${title}" dari tampilan galeri ini?`)) {
                    return;
                }

                button.closest('[data-gallery-card]')?.remove();

                const count = document.querySelector('[data-gallery-count]');
                const feedback = document.querySelector('[data-gallery-feedback]');

                if (count) {
                    count.textContent = document.querySelectorAll('[data-gallery-card]').length.toString();
                }

                if (feedback) {
                    feedback.textContent = `Foto "${title}" dihapus dari tampilan sementara.`;
                }
            });
        });
    </script>
@endpush
