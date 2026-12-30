@extends('layouts.auth')

@section('title', 'Masuk Administrator')

@section('content')
<div class="min-h-screen grid lg:grid-cols-12">
    <div class="hidden lg:flex lg:col-span-5 relative overflow-hidden bg-songket-maroon text-songket-cream p-12 flex-col justify-between">
        <div class="absolute inset-0 opacity-10 pointer-events-none">
            <svg class="w-full h-full" xmlns="http://www.w3.org/2000/svg">
                <defs>
                    <pattern id="auth-songket" width="56" height="56" patternUnits="userSpaceOnUse">
                        <path d="M28 4 L52 28 L28 52 L4 28 Z" fill="none" stroke="#C5A04F" stroke-width="1"/>
                        <path d="M28 14 L42 28 L28 42 L14 28 Z" fill="none" stroke="#C5A04F" stroke-width="0.75"/>
                        <circle cx="28" cy="28" r="3" fill="#C5A04F"/>
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#auth-songket)"/>
            </svg>
        </div>

        <div class="relative z-10 flex items-center gap-3">
            <div class="w-10 h-10 rounded-lg border border-songket-gold/60 bg-songket-maroon-dark flex items-center justify-center">
                <svg class="w-5 h-5 text-songket-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6">
                    <path d="M12 3L3 9.5L12 16L21 9.5L12 3Z"/>
                    <path d="M6 12V18.5L12 21L18 18.5V12"/>
                </svg>
            </div>
            <div>
                <p class="font-display text-lg tracking-wide text-songket-ivory">Sriwijaya Invite</p>
                <p class="text-xs tracking-widest uppercase text-songket-gold-light">Palembang Digital Heritage</p>
            </div>
        </div>

        <div class="relative z-10 flex flex-col gap-5 max-w-md">
            <div class="w-16 h-px bg-songket-gold"></div>
            <h1 class="font-serif text-4xl leading-tight text-songket-ivory">
                Keanggunan Adat Palembang dalam Pengalaman Undangan Modern.
            </h1>
            <p class="text-sm leading-relaxed text-songket-cream/80">
                Kelola acara, kurasi daftar penerima personal, pantau konfirmasi kehadiran, dan hadirkan estetika Songket Sriwijaya yang berkelas di setiap tautan undangan.
            </p>
        </div>

        <div class="relative z-10 border-t border-songket-gold/25 pt-6 flex items-center justify-between text-xs text-songket-cream/70">
            <span>Sumatera Selatan — Bumi Sriwijaya</span>
            <span class="text-songket-gold-light">Sistem Manajemen Undangan</span>
        </div>
    </div>

    <div class="lg:col-span-7 flex items-center justify-center p-6 sm:p-12 bg-songket-ivory">
        <div class="w-full max-w-md flex flex-col gap-8">
            <div class="flex flex-col gap-2">
                <span class="text-xs font-semibold uppercase tracking-widest text-songket-maroon">Portal Pengelola</span>
                <h2 class="font-display text-3xl text-songket-brown">Masuk ke Dashboard Admin</h2>
                <p class="text-sm text-songket-brown/70">Masukkan kredensial administrator untuk mengelola acara dan penerima undangan.</p>
            </div>

            @if ($errors->any())
                <div class="rounded-xl border border-red-900/20 bg-red-50 px-4 py-3 text-sm text-red-900">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.attempt') }}" class="flex flex-col gap-5">
                @csrf
                <div class="flex flex-col gap-1.5">
                    <label for="email" class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Alamat Email</label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="email"
                        placeholder="admin@sriwijayainvite.id"
                        class="w-full rounded-xl border border-songket-brown/20 bg-white px-4 py-3 text-sm text-songket-brown placeholder:text-songket-brown/40 focus:border-songket-maroon focus:outline-none focus:ring-2 focus:ring-songket-maroon/15"
                    >
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="password" class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Kata Sandi</label>
                    <input
                        id="password"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="w-full rounded-xl border border-songket-brown/20 bg-white px-4 py-3 text-sm text-songket-brown placeholder:text-songket-brown/40 focus:border-songket-maroon focus:outline-none focus:ring-2 focus:ring-songket-maroon/15"
                    >
                </div>

                <div class="flex items-center justify-between">
                    <label class="inline-flex items-center gap-2 text-sm text-songket-brown/80 cursor-pointer">
                        <input type="checkbox" name="remember" class="rounded border-songket-brown/30 text-songket-maroon focus:ring-songket-maroon/25">
                        <span>Ingat sesi saya</span>
                    </label>
                    <a href="{{ url('/') }}" class="text-xs font-medium text-songket-maroon hover:underline">Kembali ke Beranda</a>
                </div>

                <button
                    type="submit"
                    class="w-full rounded-xl bg-songket-maroon px-5 py-3.5 text-sm font-semibold text-songket-ivory shadow-sm transition hover:bg-songket-maroon-dark focus:outline-none focus:ring-2 focus:ring-songket-maroon/30 cursor-pointer"
                >
                    Masuk Dashboard
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
