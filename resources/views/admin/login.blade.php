@extends('layouts.app')

@section('title', 'Login Admin | The Forest Island Purwokerto')

@section('content')
    <section class="flex min-h-[68vh] items-center justify-center bg-white px-5 py-14 sm:px-8" aria-labelledby="admin-login-title">
        <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-6 shadow-[0_12px_30px_rgba(15,23,42,0.12)] sm:p-8">
            <div class="inline-flex items-center gap-1.5 rounded-full bg-emerald-100 px-3 py-1 text-[10px] font-semibold tracking-wide text-emerald-900">
                <span aria-hidden="true">•</span>
                PORTAL INTERNAL ADMIN
            </div>

            <h1 id="admin-login-title" class="mt-4 text-2xl font-bold tracking-tight text-[#153B2B]">Login</h1>
            <p class="mt-1 text-sm leading-6 text-slate-500">
                Masuk ke dasbor pengelolaan The Forest Island Purwokerto.
            </p>

            <form method="POST" action="{{ route('admin.login.submit') }}" class="mt-6 space-y-5">
                @csrf

                <div>
                    <label for="username" class="block text-sm font-semibold text-slate-800">Username</label>
                    <div class="relative mt-2">
                        <svg viewBox="0 0 24 24" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" fill="none" aria-hidden="true">
                            <circle cx="12" cy="8" r="3.5" stroke="currentColor" stroke-width="1.6"/>
                            <path d="M5 20c.5-3.5 2.8-5.5 7-5.5s6.5 2 7 5.5" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                        </svg>
                        <input id="username" name="username" type="text" autocomplete="username" placeholder="Masukkan username admin" required class="h-11 w-full rounded-xl bg-[#f1f3f1] pl-10 pr-4 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:ring-2 focus:ring-emerald-800/20">
                    </div>
                </div>

                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-800">Kata Sandi</label>
                    <div class="relative mt-2">
                        <svg viewBox="0 0 24 24" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-500" fill="none" aria-hidden="true">
                            <rect x="5" y="10" width="14" height="10" rx="2" stroke="currentColor" stroke-width="1.6"/>
                            <path d="M8 10V7a4 4 0 0 1 8 0v3m-4 4v2" stroke="currentColor" stroke-width="1.6" stroke-linecap="round"/>
                        </svg>
                        <input id="password" name="password" type="password" autocomplete="current-password" placeholder="Masukkan kata sandi" required class="h-11 w-full rounded-xl bg-[#f1f3f1] pl-10 pr-12 text-sm text-slate-800 outline-none transition placeholder:text-slate-400 focus:ring-2 focus:ring-emerald-800/20">
                        <button type="button" data-password-toggle aria-label="Tampilkan kata sandi" aria-pressed="false" class="absolute right-2 top-1/2 inline-flex h-8 w-8 -translate-y-1/2 items-center justify-center rounded-lg text-slate-500 transition hover:bg-white hover:text-emerald-900 focus:outline-none focus:ring-2 focus:ring-emerald-800/20">
                            <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" aria-hidden="true">
                                <path d="M3 12s3.2-6 9-6 9 6 9 6-3.2 6-9 6-9-6-9-6Z" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/>
                                <circle cx="12" cy="12" r="2.5" stroke="currentColor" stroke-width="1.6"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <label for="remember" class="flex cursor-pointer items-center gap-2 text-xs text-slate-600">
                    <input id="remember" name="remember" type="checkbox" value="1" class="h-4 w-4 rounded border-slate-300 accent-[#153B2B] focus:ring-emerald-800/20">
                    Ingat saya di perangkat ini
                </label>

                <button type="submit" class="inline-flex min-h-11 w-full items-center justify-center rounded-full bg-[#153B2B] px-5 text-sm font-semibold text-white transition hover:bg-[#0f3023] focus:outline-none focus:ring-2 focus:ring-emerald-800 focus:ring-offset-2">
                    Masuk ke Sistem
                </button>
            </form>
        </div>
    </section>
@endsection
