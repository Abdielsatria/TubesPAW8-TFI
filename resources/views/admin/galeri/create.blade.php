@extends('admin.layouts.app')

@section('title', 'Unggah Foto Baru | Admin CMS')

@section('content')
    <section class="min-h-[calc(100vh-4rem)] bg-[#F6F7F6] px-4 py-6 sm:px-6 sm:py-8 lg:px-8" aria-labelledby="gallery-form-title">
        <div class="mx-auto max-w-3xl">
            <a href="{{ route('admin.galeri.index') }}" class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-600 transition hover:text-[#153B2B]">
                <span aria-hidden="true">&larr;</span>
                Kembali ke Galeri Foto
            </a>
            <h1 id="gallery-form-title" class="mt-3 text-3xl font-bold tracking-tight text-slate-900">Unggah Foto Baru</h1>

            @include('admin.galeri._form', ['gallery' => null])
        </div>
    </section>
@endsection
