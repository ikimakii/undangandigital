@extends('layouts.invitation-base')

@section('invitation_body')
<div data-layout-arch="palembang-royal-songket" class="min-h-screen bg-songket-cream text-songket-brown relative">
    {{-- Royal Curtain Cover --}}
    <div x-show="!opened"
         x-transition:leave="transition ease-in-out duration-700"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-105"
         class="fixed inset-0 z-50 bg-songket-maroon text-songket-ivory flex flex-col justify-between p-6 sm:p-10 overflow-hidden">
        <x-ornament.songket-pattern stroke="#C5A04F" opacity="opacity-12" />

        <div class="relative z-10 flex items-start justify-between">
            <x-ornament.songket-corner color="#C5A04F" />
            <span class="text-[11px] uppercase tracking-[0.28em] text-songket-gold-light pt-2">Sriwijaya Royal Heritage</span>
            <x-ornament.songket-corner color="#C5A04F" class="rotate-90" />
        </div>

        <div class="relative z-10 max-w-xl mx-auto text-center flex flex-col items-center gap-5 my-auto">
            <x-ornament.rumah-limas color="#DFC383" class="w-48 h-24" />
            <p class="text-xs uppercase tracking-[0.25em] text-songket-gold-light">{{ $event->invitation_title }}</p>
            <h1 class="font-serif text-4xl sm:text-6xl font-semibold leading-tight text-songket-ivory">{{ $event->event_name }}</h1>
            <p class="text-xs sm:text-sm text-songket-cream/80">{{ $event->event_date->translatedFormat('l, d F Y') }}</p>

            <div class="w-full max-w-sm rounded-2xl border border-songket-gold/55 bg-songket-maroon-dark/80 px-6 py-5 backdrop-blur-xs flex flex-col gap-1.5 mt-2">
                <span class="text-[11px] uppercase tracking-widest text-songket-gold-light">Kepada Yth. Bapak/Ibu/Saudara/i</span>
                <p class="font-serif text-2xl font-semibold text-white">{{ $guest->name }}</p>
                @if ($guest->address_or_institution)
                    <p class="text-xs text-songket-cream/75">{{ $guest->address_or_institution }}</p>
                @endif
            </div>

            <button type="button" @click="openInvitation()"
                    class="mt-2 inline-flex items-center gap-2.5 rounded-full border border-songket-gold bg-songket-gold px-7 py-3 text-xs font-semibold uppercase tracking-widest text-songket-maroon-dark shadow-lg hover:bg-songket-gold-light transition cursor-pointer">
                <span>Buka Undangan</span>
            </button>
        </div>

        <div class="relative z-10 flex items-end justify-between">
            <x-ornament.songket-corner color="#C5A04F" class="-rotate-90" />
            <x-ornament.palembang-carving color="#C5A04F" />
            <x-ornament.songket-corner color="#C5A04F" class="rotate-180" />
        </div>
    </div>

    {{-- Main Ceremonial Royal Scroll --}}
    <main class="relative max-w-5xl mx-auto px-4 sm:px-8 py-12 sm:py-16 flex flex-col gap-12">
        <section class="relative rounded-3xl bg-songket-maroon text-songket-ivory border-2 border-songket-gold/70 p-8 sm:p-14 text-center overflow-hidden shadow-md flex flex-col items-center gap-6">
            <x-ornament.songket-pattern stroke="#C5A04F" opacity="opacity-10" />
            <x-ornament.rumah-limas color="#DFC383" class="relative z-10 w-40 h-20" />

            <div class="relative z-10 flex flex-col gap-2 max-w-2xl">
                <span class="text-xs uppercase tracking-[0.28em] text-songket-gold-light">{{ $event->invitation_title }}</span>
                <h2 class="font-serif text-4xl sm:text-6xl font-bold leading-tight">{{ $event->event_name }}</h2>
                <p class="text-sm text-songket-gold-light font-medium mt-1">Diselenggarakan oleh {{ $event->organizer_name }}</p>
            </div>

            @if ($event->main_image)
                <div class="relative z-10 w-full max-w-xl rounded-2xl overflow-hidden border-2 border-songket-gold/60 aspect-16/10">
                    <img src="{{ Storage::url($event->main_image) }}" alt="{{ $event->event_name }}" class="w-full h-full object-cover">
                </div>
            @endif

            <div class="relative z-10 max-w-2xl text-sm sm:text-base leading-relaxed text-songket-cream/90">
                <p class="mb-2 text-xs uppercase tracking-widest text-songket-gold-light">Tamu Kehormatan: {{ $guest->name }}</p>
                <p>{{ $event->opening_greeting }}</p>
                @if ($event->description)
                    <p class="mt-3 text-songket-cream/80">{{ $event->description }}</p>
                @endif
            </div>

            <div class="relative z-10 border-y border-songket-gold/40 py-4 px-8">
                <p class="font-serif text-2xl sm:text-3xl text-songket-gold-light">{{ $event->event_date->translatedFormat('l, d F Y') }}</p>
                <p class="text-xs sm:text-sm text-songket-cream/85 mt-1">Pukul {{ $event->event_date->format('H:i') }} WIB · {{ $event->location_name }}</p>
            </div>
        </section>

        @include('invitation.partials.cultural-quote', [
            'event' => $event,
            'boxClass' => 'bg-songket-ivory border-2 border-songket-gold/55 text-songket-brown shadow-xs',
            'ornamentColor' => '#641E2B',
        ])

        <section class="rounded-3xl bg-songket-ivory border border-songket-gold/45 p-6 sm:p-10 text-center flex flex-col gap-5">
            <h3 class="font-serif text-2xl sm:text-3xl font-semibold text-songket-maroon">Menuju Hari Bahagia</h3>
            @include('invitation.partials.countdown-actions', [
                'event' => $event,
                'invitation' => $invitation,
                'googleCalendarUrl' => $googleCalendarUrl,
                'isPreview' => $isPreview ?? false,
                'accentBg' => 'bg-songket-maroon',
                'accentText' => 'text-songket-ivory',
                'cardClass' => 'bg-songket-cream/70 border border-songket-gold/50 text-songket-maroon',
            ])
        </section>

        @include('invitation.partials.rundown-gallery', [
            'event' => $event,
            'cardClass' => 'bg-songket-ivory border border-songket-gold/45 text-songket-brown',
            'badgeClass' => 'bg-songket-maroon text-songket-gold-light',
        ])

        @include('invitation.partials.rsvp-guestbook', [
            'guest' => $guest,
            'invitation' => $invitation,
            'panelClass' => 'bg-songket-ivory border border-songket-gold/50 text-songket-brown',
            'buttonClass' => 'bg-songket-maroon text-songket-ivory hover:bg-songket-maroon-dark',
        ])

        <footer class="rounded-3xl bg-songket-maroon text-songket-cream p-8 sm:p-10 text-center flex flex-col items-center gap-3 border border-songket-gold/50">
            <x-ornament.melati-divider color="#C5A04F" />
            <p class="max-w-xl text-sm leading-relaxed text-songket-cream/90">{{ $event->closing_greeting }}</p>
            <p class="font-serif text-2xl text-songket-gold-light mt-1">{{ $event->organizer_name }}</p>
        </footer>
    </main>
</div>
@endsection
