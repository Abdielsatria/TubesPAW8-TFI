@extends('admin.layouts.app')

@section('title', 'Edit Paket Tiket & Promo | Admin CMS')

@section('content')
    <section class="min-h-screen px-4 py-6 sm:px-6 sm:py-8 lg:px-8" aria-labelledby="ticket-offer-form-title">
        <div class="mx-auto max-w-5xl">
            <a href="{{ route('admin.tiket-promo') }}" class="inline-flex items-center gap-2 text-xs font-medium text-slate-600 transition hover:text-[#153B2B]">
                <span aria-hidden="true">&larr;</span> Kembali ke Tiket &amp; Promo
            </a>
            <h1 id="ticket-offer-form-title" class="mt-3 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Edit Paket Tiket &amp; Promo</h1>
            <div class="mt-5">
                @include('admin.tiket-promo._form', ['offer' => $offer])
            </div>
        </div>
    </section>
@endsection
