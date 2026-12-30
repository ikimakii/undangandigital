@extends('layouts.invitation-base')

@section('invitation_body')
<div data-layout-arch="ampera-elegant" class="min-h-screen bg-songket-cream text-songket-brown">
    {{-- Envelope Flap Cover with Jembatan Ampera Panorama --}}
    <div x-show="!opened"
         x-transition:leave="transition ease-in-out duration-700"
         x-transition:leave-start="translate-y-0 opacity-100"
         x-transition:leave-end="translate-y-full opacity-0"
         class="fixed inset-0 z-50 bg-songket-cream flex flex-col justify-between p-6 sm:p-12 overflow-hidden">
        <x-ornament.songket-pattern stroke="#641E2B" opacity="opacity-6" />

        <div class="relative z-10 text-center pt-2">
            <span class="inline-block rounded-full border border-songket-maroon/25 bg-songket-ivory px-4 py-1 text-[11px] font-semibold uppercase tracking-[0.22em] text-songket-maroon">
                {{ $event->invitation_title }}
            </span>
        </div>

        <div class="relative z-10 max-w-xl mx-auto w-full rounded-3xl bg-songket-ivory border border-songket-gold/60 p-7 sm:p-10 text-center shadow-lg flex flex-col items-center gap-4">
            <h1 class="font-display text-3xl sm:text-5xl text-songket-maroon leading-tight">{{ $event->event_name }}</h1>
            <p class="text-xs font-medium text-songket-brown/70">{{ $event->organizer_name }}</p>

            <x-ornament.ampera-bridge color="#641E2B" class="w-full max-w-sm h-24 my-1" />

            <div class="w-full rounded-2xl bg-songket-cream/65 border border-songket-gold/40 px-5 py-3.5">
                <span class="text-[11px] uppercase tracking-wider text-songket-brown/65">Kepada Yth.</span>
                <p class="font-serif text-2xl font-semibold text-songket-brown">{{ $guest->name }}</p>
            </div>

            <button type="button" @click="openInvitation()"
                    class="mt-1 rounded-full bg-songket-maroon px-7 py-3 text-xs font-semibold uppercase tracking-widest text-songket-ivory shadow-md hover:bg-songket-maroon-dark transition cursor-pointer">
                Buka Undangan
            </button>
        </div>

        <div class="relative z-10 text-center text-xs text-songket-brown/65">
            <span>{{ $event->location_name }} · {{ $event->event_date->translatedFormat('d F Y') }}</span>
        </div>
    </div>

    {{-- Ampera Horizon Formal & Family Layout --}}
    <header class="bg-songket-maroon text-songket-ivory relative overflow-hidden pt-12 pb-10 px-4 sm:px-8 border-b-4 border-songket-gold">
        <x-ornament.songket-pattern stroke="#C5A04F" opacity="opacity-10" />
        <div class="relative z-10 max-w-5xl mx-auto flex flex-col items-center text-center gap-4">
            <span class="rounded-full border border-songket-gold/50 px-3.5 py-1 text-[11px] uppercase tracking-widest text-songket-gold-light">
                {{ $event->invitation_title }}
            </span>
            <h2 class="font-display text-3xl sm:text-5xl leading-tight">{{ $event->event_name }}</h2>
            <p class="text-sm text-songket-cream/85">Penyelenggara: {{ $event->organizer_name }}</p>
            <x-ornament.ampera-bridge color="#DFC383" class="w-full max-w-md h-24 mt-2" />
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 sm:px-8 py-10 sm:py-14 flex flex-col gap-10">
        <section class="rounded-3xl bg-songket-ivory border border-songket-gold/45 p-6 sm:p-10 grid md:grid-cols-12 gap-6 items-center">
            @if ($event->main_image)
                <div class="md:col-span-5 rounded-2xl overflow-hidden aspect-4/3 border border-songket-gold/40">
                    <img src="{{ Storage::url($event->main_image) }}" alt="{{ $event->event_name }}" class="w-full h-full object-cover">
                </div>
            @endif
            <div class="{{ $event->main_image ? 'md:col-span-7' : 'md:col-span-12 text-center max-w-2xl mx-auto' }} flex flex-col gap-3">
                <p class="text-xs font-semibold uppercase tracking-widest text-songket-maroon">Kepada Yth. {{ $guest->name }}</p>
                <p class="text-sm leading-relaxed text-songket-brown/85">{{ $event->opening_greeting }}</p>
                @if ($event->description)
                    <p class="text-sm leading-relaxed text-songket-brown/75">{{ $event->description }}</p>
                @endif
                <div class="mt-2 rounded-2xl bg-songket-cream/60 border border-songket-gold/35 px-4 py-3 inline-flex flex-col">
                    <span class="font-serif text-xl font-semibold text-songket-maroon">{{ $event->event_date->translatedFormat('l, d F Y · H:i') }} WIB</span>
                    <span class="text-xs text-songket-brown/75">{{ $event->location_name }}</span>
                </div>
            </div>
        </section>

        @include('invitation.partials.cultural-quote', [
            'event' => $event,
            'boxClass' => 'bg-songket-ivory border border-songket-maroon/20 text-songket-brown',
            'ornamentColor' => '#641E2B',
        ])

        @include('invitation.partials.countdown-actions', [
            'event' => $event,
            'invitation' => $invitation,
            'googleCalendarUrl' => $googleCalendarUrl,
            'isPreview' => $isPreview ?? false,
            'accentBg' => 'bg-songket-maroon',
            'accentText' => 'text-songket-ivory',
            'cardClass' => 'bg-songket-ivory border border-songket-gold/45 text-songket-brown',
        ])

        @include('invitation.partials.rundown-gallery', [
            'event' => $event,
            'cardClass' => 'bg-songket-ivory border border-songket-brown/12 text-songket-brown',
            'badgeClass' => 'bg-songket-maroon text-songket-ivory',
        ])

        @include('invitation.partials.rsvp-guestbook', [
            'guest' => $guest,
            'invitation' => $invitation,
            'panelClass' => 'bg-songket-ivory border border-songket-gold/40 text-songket-brown',
            'buttonClass' => 'bg-songket-maroon text-songket-ivory hover:bg-songket-maroon-dark',
        ])

        <footer class="text-center border-t border-songket-brown/15 pt-8 flex flex-col items-center gap-2">
            <x-ornament.melati-divider color="#641E2B" />
            <p class="max-w-xl text-sm text-songket-brown/80">{{ $event->closing_greeting }}</p>
            <p class="font-display text-lg text-songket-maroon">{{ $event->organizer_name }}</p>
        </footer>
    </main>
</div>
@endsection
