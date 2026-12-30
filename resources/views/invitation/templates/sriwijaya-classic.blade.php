@extends('layouts.invitation-base')

@section('invitation_body')
<div data-layout-arch="sriwijaya-classic" class="min-h-screen bg-songket-cream text-songket-brown relative">
    {{-- Sriwijaya Heritage Archway Cover --}}
    <div x-show="!opened"
         x-transition:leave="transition ease-in-out duration-700"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-105"
         class="fixed inset-0 z-50 bg-sriwijaya-emerald text-songket-ivory flex items-center justify-center p-6 overflow-hidden">
        <x-ornament.songket-pattern stroke="#C5A04F" opacity="opacity-10" />

        <div class="relative z-10 w-full max-w-lg rounded-t-[180px] rounded-b-3xl border-2 border-songket-gold/75 bg-sriwijaya-emerald-dark/90 px-6 sm:px-12 pt-16 pb-10 text-center flex flex-col items-center gap-4 shadow-2xl">
            <x-ornament.melati-divider color="#DFC383" />
            <span class="text-[11px] uppercase tracking-[0.26em] text-songket-gold-light">{{ $event->invitation_title }}</span>
            <h1 class="font-serif text-3xl sm:text-5xl font-semibold text-songket-ivory leading-tight">{{ $event->event_name }}</h1>
            <p class="text-xs text-songket-cream/80">{{ $event->event_date->translatedFormat('l, d F Y') }} · {{ $event->location_name }}</p>

            <div class="w-full rounded-2xl border border-songket-gold/45 bg-sriwijaya-emerald/70 px-5 py-4 mt-2">
                <span class="text-[10px] uppercase tracking-widest text-songket-gold-light">Kehadiran Yang Mulia / Yth.</span>
                <p class="font-serif text-2xl font-semibold text-white mt-0.5">{{ $guest->name }}</p>
            </div>

            <button type="button" @click="openInvitation()"
                    class="mt-2 rounded-full bg-songket-gold px-7 py-3 text-xs font-semibold uppercase tracking-widest text-sriwijaya-emerald-dark hover:bg-songket-gold-light transition cursor-pointer">
                Buka Undangan
            </button>
        </div>
    </div>

    {{-- Classical Sriwijaya Sanctuary Scroll --}}
    <main class="max-w-4xl mx-auto px-4 sm:px-8 py-12 sm:py-16 flex flex-col gap-12">
        <section class="rounded-t-[160px] rounded-b-3xl bg-sriwijaya-emerald text-songket-ivory border-2 border-songket-gold/70 px-6 sm:px-14 pt-16 pb-12 text-center relative overflow-hidden flex flex-col items-center gap-5">
            <x-ornament.songket-pattern stroke="#C5A04F" opacity="opacity-8" />
            <x-ornament.melati-divider color="#DFC383" class="relative z-10" />
            <span class="relative z-10 text-xs uppercase tracking-[0.28em] text-songket-gold-light">{{ $event->invitation_title }}</span>
            <h2 class="relative z-10 font-serif text-4xl sm:text-5xl font-bold leading-tight">{{ $event->event_name }}</h2>
            <p class="relative z-10 text-sm text-songket-gold-light">Oleh {{ $event->organizer_name }}</p>

            @if ($event->main_image)
                <div class="relative z-10 w-full max-w-md rounded-t-[120px] rounded-b-2xl overflow-hidden border-2 border-songket-gold/60 aspect-4/3 mt-2">
                    <img src="{{ Storage::url($event->main_image) }}" alt="{{ $event->event_name }}" class="w-full h-full object-cover">
                </div>
            @endif

            <p class="relative z-10 max-w-xl text-sm leading-relaxed text-songket-cream/90 mt-2">
                Kepada Yth. <strong class="text-songket-gold-light">{{ $guest->name }}</strong> — {{ $event->opening_greeting }}
            </p>
            @if ($event->description)
                <p class="relative z-10 max-w-xl text-xs sm:text-sm text-songket-cream/80">{{ $event->description }}</p>
            @endif

            <div class="relative z-10 rounded-2xl border border-songket-gold/50 bg-sriwijaya-emerald-dark/70 px-7 py-4 mt-2">
                <p class="font-serif text-2xl text-songket-gold-light">{{ $event->event_date->translatedFormat('l, d F Y') }}</p>
                <p class="text-xs text-songket-cream/85 mt-0.5">{{ $event->event_date->format('H:i') }} WIB · {{ $event->location_name }}</p>
            </div>
        </section>

        @include('invitation.partials.cultural-quote', [
            'event' => $event,
            'boxClass' => 'bg-songket-ivory border border-sriwijaya-emerald/30 text-songket-brown',
            'ornamentColor' => '#174D3D',
        ])

        @include('invitation.partials.countdown-actions', [
            'event' => $event,
            'invitation' => $invitation,
            'googleCalendarUrl' => $googleCalendarUrl,
            'isPreview' => $isPreview ?? false,
            'accentBg' => 'bg-sriwijaya-emerald',
            'accentText' => 'text-songket-ivory',
            'cardClass' => 'bg-sriwijaya-emerald text-songket-ivory border border-songket-gold/55',
        ])

        @include('invitation.partials.rundown-gallery', [
            'event' => $event,
            'cardClass' => 'bg-songket-ivory border border-sriwijaya-emerald/25 text-songket-brown',
            'badgeClass' => 'bg-sriwijaya-emerald text-songket-gold-light',
        ])

        @include('invitation.partials.rsvp-guestbook', [
            'guest' => $guest,
            'invitation' => $invitation,
            'panelClass' => 'bg-songket-ivory border border-sriwijaya-emerald/25 text-songket-brown',
            'buttonClass' => 'bg-sriwijaya-emerald text-songket-ivory hover:bg-sriwijaya-emerald-dark',
        ])

        <footer class="rounded-3xl bg-sriwijaya-emerald text-songket-cream p-8 text-center flex flex-col items-center gap-3 border border-songket-gold/50">
            <x-ornament.palembang-carving color="#C5A04F" />
            <p class="max-w-lg text-sm text-songket-cream/85">{{ $event->closing_greeting }}</p>
            <p class="font-serif text-xl text-songket-gold-light">{{ $event->organizer_name }}</p>
        </footer>
    </main>
</div>
@endsection
