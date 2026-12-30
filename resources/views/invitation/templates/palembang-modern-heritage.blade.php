@extends('layouts.invitation-base')

@section('invitation_body')
<div data-layout-arch="palembang-modern-heritage" class="min-h-screen bg-songket-ivory text-songket-brown">
    {{-- Asymmetric Editorial Slide-Up Veil Cover --}}
    <div x-show="!opened"
         x-transition:leave="transition ease-out duration-700"
         x-transition:leave-start="translate-y-0 opacity-100"
         x-transition:leave-end="-translate-y-full opacity-0"
         class="fixed inset-0 z-50 bg-songket-cream grid lg:grid-cols-12 overflow-hidden">
        <div class="lg:col-span-7 relative p-8 sm:p-14 flex flex-col justify-between border-b lg:border-b-0 lg:border-r border-songket-maroon/15">
            <x-ornament.songket-pattern stroke="#641E2B" opacity="opacity-5" />
            <div class="relative z-10 flex items-center gap-3">
                <span class="w-8 h-px bg-songket-maroon"></span>
                <span class="text-xs font-semibold uppercase tracking-[0.22em] text-songket-maroon">{{ $event->invitation_title }}</span>
            </div>
            <div class="relative z-10 flex flex-col gap-4 my-auto py-6">
                <p class="font-serif text-6xl sm:text-8xl font-light text-songket-maroon/25">{{ $event->event_date->format('d.m.Y') }}</p>
                <h1 class="font-display text-4xl sm:text-6xl text-songket-brown leading-tight">{{ $event->event_name }}</h1>
                <p class="text-sm text-songket-brown/75">Oleh {{ $event->organizer_name }} · {{ $event->location_name }}</p>
            </div>
            <div class="relative z-10">
                <x-ornament.palembang-carving color="#641E2B" />
            </div>
        </div>

        <div class="lg:col-span-5 bg-songket-ivory p-8 sm:p-14 flex flex-col justify-center items-start gap-6">
            <span class="rounded-full bg-songket-maroon/10 px-3 py-1 text-[11px] font-semibold uppercase tracking-wider text-songket-maroon">
                Undangan Personal
            </span>
            <div class="flex flex-col gap-1">
                <span class="text-xs text-songket-brown/60">Teruntuk Yth.</span>
                <p class="font-serif text-3xl font-semibold text-songket-brown">{{ $guest->name }}</p>
                @if ($guest->address_or_institution)
                    <p class="text-xs text-songket-brown/65">{{ $guest->address_or_institution }}</p>
                @endif
            </div>
            <button type="button" @click="openInvitation()"
                    class="rounded-xl bg-songket-maroon px-6 py-3.5 text-xs font-semibold uppercase tracking-widest text-songket-ivory hover:bg-songket-maroon-dark transition cursor-pointer">
                Buka Undangan &rarr;
            </button>
        </div>
    </div>

    {{-- Editorial Two-Column Asymmetric Layout --}}
    <main class="max-w-6xl mx-auto px-4 sm:px-8 py-10 sm:py-16 flex flex-col gap-14">
        <section class="grid lg:grid-cols-12 gap-8 items-center border-b border-songket-brown/12 pb-12">
            <div class="lg:col-span-5 flex flex-col gap-4 border-l-4 border-songket-maroon pl-6">
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-songket-gold">{{ $event->event_type_label }}</span>
                <h2 class="font-display text-3xl sm:text-5xl text-songket-brown leading-tight">{{ $event->event_name }}</h2>
                <p class="text-sm font-medium text-songket-maroon">{{ $event->organizer_name }}</p>
                <div class="pt-2 text-xs text-songket-brown/75 flex flex-col gap-1">
                    <p class="font-semibold text-sm text-songket-brown">{{ $event->event_date->translatedFormat('l, d F Y · H:i') }} WIB</p>
                    <p>{{ $event->location_name }}</p>
                </div>
            </div>

            <div class="lg:col-span-7 flex flex-col gap-5 bg-songket-cream/55 rounded-3xl p-6 sm:p-9 border border-songket-gold/35">
                @if ($event->main_image)
                    <img src="{{ Storage::url($event->main_image) }}" alt="{{ $event->event_name }}" class="w-full h-64 object-cover rounded-2xl">
                @endif
                <p class="text-xs font-semibold uppercase tracking-widest text-songket-maroon">Yth. {{ $guest->name }}</p>
                <p class="text-sm leading-relaxed text-songket-brown/85">{{ $event->opening_greeting }}</p>
                @if ($event->description)
                    <p class="text-sm leading-relaxed text-songket-brown/75">{{ $event->description }}</p>
                @endif
            </div>
        </section>

        @include('invitation.partials.cultural-quote', [
            'event' => $event,
            'boxClass' => 'bg-songket-cream/60 border-l-4 border-songket-gold text-songket-brown',
            'ornamentColor' => '#641E2B',
        ])

        @include('invitation.partials.countdown-actions', [
            'event' => $event,
            'invitation' => $invitation,
            'googleCalendarUrl' => $googleCalendarUrl,
            'isPreview' => $isPreview ?? false,
            'accentBg' => 'bg-songket-maroon',
            'accentText' => 'text-songket-ivory',
            'cardClass' => 'bg-songket-cream/50 border border-songket-brown/12 text-songket-brown',
        ])

        @include('invitation.partials.rundown-gallery', [
            'event' => $event,
            'cardClass' => 'bg-white border-l-4 border-songket-gold shadow-2xs text-songket-brown',
            'badgeClass' => 'bg-songket-cream text-songket-maroon',
        ])

        @include('invitation.partials.rsvp-guestbook', [
            'guest' => $guest,
            'invitation' => $invitation,
            'panelClass' => 'bg-songket-cream/35 border border-songket-brown/12 text-songket-brown',
            'buttonClass' => 'bg-songket-maroon text-songket-ivory hover:bg-songket-maroon-dark',
        ])

        <footer class="border-t border-songket-brown/12 pt-8 text-center flex flex-col items-center gap-2">
            <p class="max-w-xl text-sm text-songket-brown/75">{{ $event->closing_greeting }}</p>
            <p class="font-display text-lg text-songket-maroon mt-1">{{ $event->organizer_name }}</p>
        </footer>
    </main>
</div>
@endsection
