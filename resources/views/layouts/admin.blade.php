<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('app.name', 'Sriwijaya Invite') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;0,700;1,500&family=Playfair+Display:wght@500;600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-[#FAF7F0] font-sans text-songket-brown antialiased" x-data="{ sidebarOpen: false }">
    <div x-show="sidebarOpen" x-cloak class="fixed inset-0 z-40 bg-songket-brown/50 lg:hidden" @click="sidebarOpen = false"></div>

    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
        class="fixed inset-y-0 left-0 z-50 w-68 bg-songket-maroon text-songket-cream transition-transform duration-200 flex flex-col justify-between border-r border-songket-gold/25"
    >
        <div class="flex flex-col gap-6 p-6">
            <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 pb-4 border-b border-songket-gold/20">
                <div class="w-10 h-10 rounded-xl bg-songket-maroon-dark border border-songket-gold/60 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-songket-gold" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7">
                        <path d="M12 3L3 9.5L12 16L21 9.5L12 3Z"/>
                        <path d="M6 12V18.5L12 21L18 18.5V12"/>
                    </svg>
                </div>
                <div>
                    <span class="block font-display text-base font-semibold text-songket-ivory tracking-wide">Sriwijaya Invite</span>
                    <span class="block text-[11px] uppercase tracking-widest text-songket-gold-light">Admin Console</span>
                </div>
            </a>

            <nav class="flex flex-col gap-1.5 text-sm">
                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-medium transition {{ request()->routeIs('admin.dashboard') ? 'bg-songket-gold/20 text-songket-ivory border border-songket-gold/40' : 'text-songket-cream/80 hover:bg-white/5 hover:text-songket-ivory' }}">
                    <svg class="w-4 h-4 text-songket-gold-light shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="3" width="7" height="9" rx="1.5"/>
                        <rect x="14" y="3" width="7" height="5" rx="1.5"/>
                        <rect x="14" y="12" width="7" height="9" rx="1.5"/>
                        <rect x="3" y="16" width="7" height="5" rx="1.5"/>
                    </svg>
                    <span>Ringkasan Dashboard</span>
                </a>

                <a href="{{ route('admin.events.index') }}"
                   class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-medium transition {{ request()->routeIs('admin.events.*') ? 'bg-songket-gold/20 text-songket-ivory border border-songket-gold/40' : 'text-songket-cream/80 hover:bg-white/5 hover:text-songket-ivory' }}">
                    <svg class="w-4 h-4 text-songket-gold-light shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <rect x="3" y="4" width="18" height="18" rx="2"/>
                        <path d="M16 2v4M8 2v4M3 10h18"/>
                    </svg>
                    <span>Manajemen Acara</span>
                </a>

                @if(Route::has('admin.guests.index'))
                <a href="{{ route('admin.guests.index') }}"
                   class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-medium transition {{ request()->routeIs('admin.guests.*') ? 'bg-songket-gold/20 text-songket-ivory border border-songket-gold/40' : 'text-songket-cream/80 hover:bg-white/5 hover:text-songket-ivory' }}">
                    <svg class="w-4 h-4 text-songket-gold-light shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                    <span>Penerima & Kode Unik</span>
                </a>
                @endif

                <a href="{{ route('admin.templates.index') }}"
                   class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-medium transition {{ request()->routeIs('admin.templates.*') ? 'bg-songket-gold/20 text-songket-ivory border border-songket-gold/40' : 'text-songket-cream/80 hover:bg-white/5 hover:text-songket-ivory' }}">
                    <svg class="w-4 h-4 text-songket-gold-light shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M12 2L2 7l10 5 10-5-10-5Z"/>
                        <path d="M2 17l10 5 10-5M2 12l10 5 10-5"/>
                    </svg>
                    <span>Tema Palembang</span>
                </a>

                @if(Route::has('admin.reports.index'))
                <a href="{{ route('admin.reports.index') }}"
                   class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 font-medium transition {{ request()->routeIs('admin.reports.*') ? 'bg-songket-gold/20 text-songket-ivory border border-songket-gold/40' : 'text-songket-cream/80 hover:bg-white/5 hover:text-songket-ivory' }}">
                    <svg class="w-4 h-4 text-songket-gold-light shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M3 3v18h18"/>
                        <path d="M7 14l4-4 4 4 5-6"/>
                    </svg>
                    <span>Laporan & Statistik</span>
                </a>
                @endif
            </nav>
        </div>

        <div class="p-6 border-t border-songket-gold/20 flex flex-col gap-3">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 rounded-full bg-songket-gold/20 border border-songket-gold/50 flex items-center justify-center text-xs font-semibold text-songket-gold-light">
                    {{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 2)) }}
                </div>
                <div class="min-w-0">
                    <p class="text-xs font-semibold text-songket-ivory truncate">{{ auth()->user()->name }}</p>
                    <p class="text-[11px] text-songket-cream/70 truncate">{{ auth()->user()->email }}</p>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 rounded-lg border border-songket-gold/30 px-3 py-2 text-xs font-medium text-songket-cream hover:bg-songket-maroon-dark transition cursor-pointer">
                    <span>Keluar Sesi</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="lg:pl-68 flex flex-col min-h-screen">
        <header class="sticky top-0 z-30 bg-songket-ivory/90 backdrop-blur border-b border-songket-brown/10 px-4 sm:px-8 py-4 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <button type="button" @click="sidebarOpen = true" class="lg:hidden rounded-lg border border-songket-brown/15 p-2 text-songket-brown">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                        <path d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </button>
                <div>
                    <h1 class="font-display text-xl text-songket-brown">@yield('header', 'Dashboard')</h1>
                    @hasSection('subheader')
                        <p class="text-xs text-songket-brown/65">@yield('subheader')</p>
                    @endif
                </div>
            </div>
            <div class="flex items-center gap-2.5">
                @yield('actions')
            </div>
        </header>

        <main class="grow p-4 sm:p-8 flex flex-col gap-6 max-w-7xl w-full mx-auto">
            @if (session('status'))
                <div class="rounded-xl border border-sriwijaya-emerald/25 bg-sriwijaya-emerald/8 px-4 py-3 text-sm text-sriwijaya-emerald flex items-center justify-between">
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl border border-red-900/20 bg-red-50 px-4 py-3 text-sm text-red-900 flex flex-col gap-1">
                    <p class="font-semibold">Mohon periksa kembali isian berikut:</p>
                    <ul class="list-disc pl-5 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>
    </div>
</body>
</html>
