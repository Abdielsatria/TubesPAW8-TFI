@extends('admin.layouts.app')

@section('title', $sectionTitle.' | Admin CMS')

@section('content')
    <section class="p-4 sm:p-6 lg:p-8" aria-labelledby="section-placeholder-title">
        <div class="rounded-2xl border border-slate-200 bg-[#fbfcfb] p-6 sm:p-10">
            <h1 id="section-placeholder-title" class="text-2xl font-bold tracking-tight text-[#153B2B]">{{ $sectionTitle }}</h1>
            <p class="mt-2 text-sm leading-6 text-slate-600">Halaman ini akan tersedia segera.</p>
        </div>
    </section>
@endsection
