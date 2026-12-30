@props([
    'event',
    'invitation',
    'googleCalendarUrl',
    'isPreview' => false,
    'accentBg' => 'bg-songket-maroon',
    'accentText' => 'text-songket-ivory',
    'cardClass' => 'bg-songket-ivory border border-songket-gold/35 text-songket-brown',
])
@php
    $icsUrl = $isPreview ? '#' : route('invitation.ics', $invitation->unique_code);
    $contactDigits = $event->contact_phone ? preg_replace('/\D+/', '', $event->contact_phone) : null;
    if ($contactDigits && str_starts_with($contactDigits, '08')) {
        $contactDigits = '62' . substr($contactDigits, 1);
    }
@endphp

<div class="flex flex-col gap-5">
    <div class="grid grid-cols-4 gap-2.5 sm:gap-4 max-w-md mx-auto w-full">
        <div class="rounded-2xl p-3 sm:p-4 text-center {{ $cardClass }}">
            <span class="block font-serif text-2xl sm:text-3xl font-bold tabular-nums" x-text="countdown.days">00</span>
            <span class="text-[10px] sm:text-xs uppercase tracking-widest opacity-70">Hari</span>
        </div>
        <div class="rounded-2xl p-3 sm:p-4 text-center {{ $cardClass }}">
            <span class="block font-serif text-2xl sm:text-3xl font-bold tabular-nums" x-text="countdown.hours">00</span>
            <span class="text-[10px] sm:text-xs uppercase tracking-widest opacity-70">Jam</span>
        </div>
        <div class="rounded-2xl p-3 sm:p-4 text-center {{ $cardClass }}">
            <span class="block font-serif text-2xl sm:text-3xl font-bold tabular-nums" x-text="countdown.minutes">00</span>
            <span class="text-[10px] sm:text-xs uppercase tracking-widest opacity-70">Menit</span>
        </div>
        <div class="rounded-2xl p-3 sm:p-4 text-center {{ $cardClass }}">
            <span class="block font-serif text-2xl sm:text-3xl font-bold tabular-nums" x-text="countdown.seconds">00</span>
            <span class="text-[10px] sm:text-xs uppercase tracking-widest opacity-70">Detik</span>
        </div>
    </div>

    <div class="flex flex-wrap items-center justify-center gap-2.5 pt-1">
        <a href="{{ $googleCalendarUrl }}" target="_blank" rel="noopener"
           class="inline-flex items-center gap-2 rounded-full {{ $accentBg }} {{ $accentText }} px-4 py-2.5 text-xs font-semibold shadow-xs transition hover:opacity-90">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
            <span>Simpan Google Calendar</span>
        </a>

        @if (! $isPreview)
            <a href="{{ $icsUrl }}"
               class="inline-flex items-center gap-2 rounded-full border border-songket-gold/60 bg-white/80 px-4 py-2.5 text-xs font-semibold text-songket-brown hover:bg-white transition">
                <span>Unduh Kalender (.ics)</span>
            </a>
        @endif

        @if ($event->google_maps_url)
            <a href="{{ $event->google_maps_url }}" target="_blank" rel="noopener"
               class="inline-flex items-center gap-2 rounded-full border border-songket-gold/60 bg-white/80 px-4 py-2.5 text-xs font-semibold text-songket-brown hover:bg-white transition">
                <svg class="w-4 h-4 text-songket-maroon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0Z"/><circle cx="12" cy="10" r="3"/></svg>
                <span>Buka Google Maps</span>
            </a>
        @endif

        @if ($contactDigits)
            <a href="https://wa.me/{{ $contactDigits }}" target="_blank" rel="noopener"
               class="inline-flex items-center gap-2 rounded-full border border-sriwijaya-emerald/40 bg-white/85 px-4 py-2.5 text-xs font-semibold text-sriwijaya-emerald hover:bg-white transition">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.13.96.36 1.9.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.91.34 1.85.57 2.81.7A2 2 0 0 1 22 16.92Z"/></svg>
                <span>Hubungi {{ $event->contact_name ?: 'Penyelenggara' }}</span>
            </a>
        @endif
    </div>
</div>
