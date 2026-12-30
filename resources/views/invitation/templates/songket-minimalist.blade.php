@extends('layouts.invitation-base')

@section('invitation_body')
<div data-layout-arch="songket-minimalist" class="min-h-screen bg-songket-ivory text-songket-brown">
    {{-- Minimalist Whisper Fade & Drift Cover --}}
    <div x-show="!opened"
         x-transition:leave="transition ease-out duration-500"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         class="fixed inset-0 z-50 bg-songket-ivory flex items-center justify-center p-6">
        <div class="w-full max-w-md border border-songket-brown/15 p-8 sm:p-12 text-center flex flex-col items-center gap-6">
            <x-ornament.melati-divider color="#C5A04F" />
            <span class="text-[10px] uppercase tracking-[0.3em] text-songket-brown/60">{{ $event->invitation_title }}</span>
            <h1 class="font-serif text-4xl sm:text-5xl font-medium text-songket-brown leading-tight">{{ $event->event_name }}</h1>
            <div class="w-12 h-px bg-songket-gold"></div>
            <div class="flex flex-col gap-1">
                <span class="text-[11px] text-songket-brown/55">Kepada Yth.</span>
                <p class="font-serif text-2xl text-songket-brown">{{ $guest->name }}</p>
            </div>
            <button type="button" @click="openInvitation()"
                    class="border border-songket-brown bg-songket-brown px-7 py-2.5 text-xs font-medium uppercase tracking-[0.22em] text-songket-ivory hover:bg-songket-maroon hover:border-songket-maroon transition cursor-pointer">
                Buka Undangan
            </button>
        </div>
    </div>

    {{-- Fine-Art Single-Column Typography Layout --}}
    <main class="max-w-3xl mx-auto px-5 sm:px-8 py-14 sm:py-20 flex flex-col gap-14">
        <header class="text-center flex flex-col items-center gap-5 border-b border-songket-brown/12 pb-12">
            <span class="text-[11px] uppercase tracking-[0.3em] text-songket-gold">{{ $event->invitation_title }}</span>
            <h2 class="font-serif text-4xl sm:text-6xl font-medium leading-tight text-songket-brown">{{ $event->event_name }}</h2>
            <p class="text-xs uppercase tracking-[0.2em] text-songket-brown/60">{{ $event->organizer_name }}</p>

            @if ($event->main_image)
                <div class="w-full max-w-lg overflow-hidden rounded-xl border border-songket-brown/10 aspect-16/10 mt-2">
                    <img src="{{ Storage::url($event->main_image) }}" alt="{{ $event->event_name }}" class="w-full h-full object-cover">
                </div>
            @endif

            <p class="max-w-xl text-sm leading-relaxed text-songket-brown/80 mt-2">
                Yth. <strong>{{ $guest->name }}</strong> — {{ $event->opening_greeting }}
            </p>
            @if ($event->description)
                <p class="max-w-xl text-sm leading-relaxed text-songket-brown/70">{{ $event->description }}</p>
            @endif

            <div class="pt-2">
                <p class="font-serif text-2xl text-songket-brown">{{ $event->event_date->translatedFormat('l, d F Y') }}</p>
                <p class="text-xs text-songket-brown/65 mt-1">{{ $event->event_date->format('H:i') }} WIB · {{ $event->location_name }}</p>
            </div>
        </header>

        @include('invitation.partials.cultural-quote', [
            'event' => $event,
            'boxClass' => 'bg-white border border-songket-brown/12 text-songket-brown',
            'ornamentColor' => '#C5A04F',
        ])

        @include('invitation.partials.countdown-actions', [
            'event' => $event,
            'invitation' => $invitation,
            'googleCalendarUrl' => $googleCalendarUrl,
            'isPreview' => $isPreview ?? false,
            'accentBg' => 'bg-songket-brown',
            'accentText' => 'text-songket-ivory',
            'cardClass' => 'bg-white border border-songket-brown/12 text-songket-brown',
        ])

        @include('invitation.partials.rundown-gallery', [
            'event' => $event,
            'cardClass' => 'bg-white border border-songket-brown/12 text-songket-brown',
            'badgeClass' => 'bg-songket-brown text-songket-ivory',
        ])

        @include('invitation.partials.rsvp-guestbook', [
            'guest' => $guest,
            'invitation' => $invitation,
            'panelClass' => 'bg-white border border-songket-brown/12 text-songket-brown',
            'buttonClass' => 'bg-songket-brown text-songket-ivory hover:bg-songket-maroon',
        ])

        <footer class="border-t border-songket-brown/12 pt-10 text-center flex flex-col items-center gap-3">
            <x-ornament.melati-divider color="#C5A04F" />
            <p class="max-w-md text-xs sm:text-sm leading-relaxed text-songket-brown/75">{{ $event->closing_greeting }}</p>
            <p class="font-serif text-xl text-songket-brown">{{ $event->organizer_name }}</p>
        </footer>
    </main>
</div>
@endsection
