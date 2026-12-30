<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Sriwijaya Invite') }} — Undangan Digital Budaya Palembang</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-songket-ivory text-songket-brown font-sans antialiased">
    <header class="bg-songket-maroon text-songket-ivory relative overflow-hidden border-b-4 border-songket-gold">
        <x-ornament.songket-pattern stroke="#C5A04F" opacity="opacity-10" />

        <nav class="relative z-10 max-w-6xl mx-auto px-6 py-5 flex items-center justify-between">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl border border-songket-gold/60 bg-songket-maroon-dark flex items-center justify-center">
                    <svg class="w-5 h-5 text-songket-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M12 3L3 9.5L12 16L21 9.5L12 3Z"/>
                        <path d="M6 12V18.5L12 21L18 18.5V12"/>
                    </svg>
                </div>
                <div>
                    <span class="block font-display text-lg tracking-wide text-songket-ivory">Sriwijaya Invite</span>
                    <span class="block text-[10px] uppercase tracking-[0.25em] text-songket-gold-light">Palembang — Sumatera Selatan</span>
                </div>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="rounded-full bg-songket-gold px-5 py-2 text-xs font-semibold uppercase tracking-wider text-songket-maroon-dark hover:bg-songket-gold-light transition">
                        Buka Dashboard Admin
                    </a>
                @else
                    <a href="{{ route('login') }}" class="rounded-full border border-songket-gold/70 bg-songket-maroon-dark/60 px-5 py-2 text-xs font-semibold uppercase tracking-wider text-songket-ivory hover:bg-songket-gold hover:text-songket-maroon-dark transition">
                        Login Admin
                    </a>
                @endauth
            </div>
        </nav>

        <div class="relative z-10 max-w-6xl mx-auto px-6 pt-10 pb-20 grid lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 flex flex-col gap-5">
                <span class="inline-flex w-fit rounded-full border border-songket-gold/45 bg-songket-maroon-dark/60 px-3.5 py-1 text-[11px] font-semibold uppercase tracking-[0.22em] text-songket-gold-light">
                    Platform Undangan Digital Beridentitas Budaya
                </span>
                <h1 class="font-serif text-4xl sm:text-6xl font-semibold leading-tight text-songket-ivory">
                    Kemewahan Songket & Keanggunan Palembang dalam Satu Tautan Personal.
                </h1>
                <p class="text-sm sm:text-base leading-relaxed text-songket-cream/85 max-w-xl">
                    Rancang undangan pernikahan adat, acara resmi instansi, wisuda, maupun syukuran keluarga dengan 5 arsitektur tema khas Bumi Sriwijaya, kode undangan unik personal, konfirmasi RSVP interaktif, dan pelaporan lengkap.
                </p>
                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="{{ auth()->check() ? route('admin.dashboard') : route('login') }}"
                       class="rounded-full bg-songket-gold px-6 py-3 text-xs font-semibold uppercase tracking-widest text-songket-maroon-dark hover:bg-songket-gold-light transition">
                        Kelola Undangan
                    </a>
                    <a href="#koleksi-tema"
                       class="rounded-full border border-songket-cream/40 px-6 py-3 text-xs font-semibold uppercase tracking-widest text-songket-cream hover:bg-white/10 transition">
                        Jelajahi 5 Tema Palembang
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5 rounded-3xl border border-songket-gold/55 bg-songket-maroon-dark/80 p-7 flex flex-col items-center text-center gap-4">
                <x-ornament.rumah-limas color="#DFC383" class="w-44 h-24" />
                <p class="font-serif text-2xl italic text-songket-gold-light">"Tabik pun, salam takzim dari Bumi Sriwijaya"</p>
                <p class="text-xs leading-relaxed text-songket-cream/75">
                    Memadukan ornamen Songket Lepus, siluet Rumah Limas, dan garis arsitektural Jembatan Ampera secara minimalis dan modern.
                </p>
                <x-ornament.ampera-bridge color="#C5A04F" class="w-full max-w-xs h-20 opacity-90" />
            </div>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-6 py-16 flex flex-col gap-16">
        <section id="koleksi-tema" class="flex flex-col gap-8">
            <div class="text-center max-w-2xl mx-auto flex flex-col items-center gap-2">
                <span class="text-xs font-semibold uppercase tracking-[0.22em] text-songket-maroon">Identitas Visual Sumatera Selatan</span>
                <h2 class="font-display text-3xl text-songket-brown">Lima Tema Eksklusif Khas Palembang</h2>
                <p class="text-sm text-songket-brown/70">Setiap template dirancang dengan struktur layout, palet warna Songket, dan animasi pembukaan amplop yang berbeda nyata.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                @foreach ($templates as $tpl)
                    <div class="rounded-2xl border border-songket-brown/10 bg-white overflow-hidden flex flex-col justify-between shadow-2xs">
                        <div class="p-5 text-white flex items-center justify-between" style="background-color: {{ $tpl->primary_color }}">
                            <div>
                                <h3 class="font-display text-lg">{{ $tpl->name }}</h3>
                                <p class="text-[11px] opacity-80">{{ $tpl->recommended_for }}</p>
                            </div>
                            <span class="w-4 h-4 rounded-full border border-white/40" style="background-color: {{ $tpl->secondary_color }}"></span>
                        </div>
                        <div class="p-5">
                            <p class="text-xs leading-relaxed text-songket-brown/75">{{ $tpl->description }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        @if ($sampleInvitations->isNotEmpty())
        <section class="rounded-3xl bg-songket-cream/65 border border-songket-gold/45 p-8 sm:p-10 flex flex-col gap-6">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-[0.2em] text-songket-maroon">Contoh Tautan Personal Aktif</span>
                    <h2 class="font-display text-2xl sm:text-3xl text-songket-brown mt-1">Lihat Simulasi Undangan Penerima</h2>
                </div>
                <p class="text-xs text-songket-brown/70">Klik salah satu kode unik di bawah untuk mencoba animasi buka undangan & RSVP</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach ($sampleInvitations as $inv)
                    <a href="{{ route('invitation.show', $inv->unique_code) }}"
                       class="rounded-2xl bg-songket-ivory border border-songket-gold/45 p-5 flex flex-col justify-between gap-3 hover:border-songket-maroon transition group">
                        <div class="flex flex-col gap-1">
                            <span class="text-[11px] font-mono font-semibold text-songket-maroon">{{ $inv->unique_code }}</span>
                            <h3 class="font-serif text-xl font-semibold text-songket-brown group-hover:text-songket-maroon transition">{{ $inv->guest?->name }}</h3>
                            <p class="text-xs text-songket-brown/65">{{ $inv->event?->event_name }}</p>
                        </div>
                        <div class="flex items-center justify-between pt-2 border-t border-songket-brown/10 text-xs">
                            <span class="text-songket-brown/60">Tema: {{ $inv->event?->template?->name }}</span>
                            <span class="font-semibold text-songket-maroon">Buka &rarr;</span>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
        @endif
    </main>

    <footer class="border-t border-songket-brown/10 py-8 text-center text-xs text-songket-brown/60">
        <p>{{ config('app.name', 'Sriwijaya Invite') }} — Aplikasi Undangan Digital Budaya Palembang, Sumatera Selatan.</p>
    </footer>
</body>
</html>
