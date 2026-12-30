@props([
    'event',
    'boxClass' => 'bg-songket-ivory/90 border border-songket-gold/45 text-songket-brown',
    'ornamentColor' => '#C5A04F',
])
@if ($event->enable_palembang_adat && ($event->palembang_greeting || $event->palembang_pantun))
    <div class="rounded-3xl p-6 sm:p-8 text-center flex flex-col items-center gap-4 {{ $boxClass }}">
        <x-ornament.palembang-carving :color="$ornamentColor" />
        @if ($event->palembang_greeting)
            <p class="font-serif text-xl sm:text-2xl italic leading-relaxed">{{ $event->palembang_greeting }}</p>
        @endif
        @if ($event->palembang_pantun)
            <blockquote class="max-w-lg text-xs sm:text-sm leading-relaxed whitespace-pre-line opacity-85 border-t border-songket-gold/30 pt-3">
                {{ $event->palembang_pantun }}
            </blockquote>
        @endif
    </div>
@endif
