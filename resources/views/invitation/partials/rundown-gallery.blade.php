@props([
    'event',
    'cardClass' => 'bg-white/90 border border-songket-gold/35 text-songket-brown',
    'badgeClass' => 'bg-songket-maroon text-songket-ivory',
])

<div class="flex flex-col gap-8">
    @if (is_array($event->rundown) && count($event->rundown) > 0)
        <div class="flex flex-col gap-4">
            <div class="text-center flex flex-col items-center gap-2">
                <span class="text-[11px] font-semibold uppercase tracking-[0.22em] text-songket-gold">Rangkaian Acara</span>
                <h3 class="font-serif text-2xl sm:text-3xl font-semibold">Susunan Acara</h3>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                @foreach ($event->rundown as $item)
                    <div class="rounded-2xl p-5 flex flex-col gap-2 {{ $cardClass }}">
                        @if (! empty($item['time']))
                            <span class="inline-flex w-fit rounded-full px-3 py-1 text-[11px] font-semibold {{ $badgeClass }}">
                                {{ $item['time'] }}
                            </span>
                        @endif
                        <h4 class="font-serif text-xl font-semibold">{{ $item['title'] ?? '' }}</h4>
                        @if (! empty($item['description']))
                            <p class="text-xs sm:text-sm opacity-75 leading-relaxed">{{ $item['description'] }}</p>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div class="rounded-2xl p-5 flex flex-col gap-2 {{ $cardClass }}">
            <span class="text-[11px] font-semibold uppercase tracking-widest opacity-60">Lokasi Penyelenggaraan</span>
            <h4 class="font-serif text-xl font-semibold">{{ $event->location_name }}</h4>
            <p class="text-xs sm:text-sm opacity-80 leading-relaxed">{{ $event->location_address }}</p>
            @if ($event->google_maps_url)
                <a href="{{ $event->google_maps_url }}" target="_blank" rel="noopener" class="mt-2 inline-flex items-center gap-1.5 text-xs font-semibold text-songket-maroon hover:underline">
                    <span>Petunjuk Arah Google Maps &rarr;</span>
                </a>
            @endif
        </div>

        <div class="rounded-2xl p-5 flex flex-col justify-between gap-3 {{ $cardClass }}">
            @if ($event->dress_code)
                <div>
                    <span class="text-[11px] font-semibold uppercase tracking-widest opacity-60">Dress Code</span>
                    <p class="font-serif text-xl font-semibold mt-0.5">{{ $event->dress_code }}</p>
                </div>
            @endif
            @if ($event->contact_name || $event->contact_phone)
                <div class="border-t border-songket-gold/25 pt-3">
                    <span class="text-[11px] font-semibold uppercase tracking-widest opacity-60">Informasi Kontak Penyelenggara</span>
                    <p class="text-sm font-semibold mt-0.5">{{ $event->contact_name }} {{ $event->contact_phone ? '· ' . $event->contact_phone : '' }}</p>
                </div>
            @endif
        </div>
    </div>

    @if ($event->google_maps_embed)
        <div class="rounded-3xl overflow-hidden border border-songket-gold/40 shadow-xs h-72 bg-songket-cream/40">
            <iframe
                src="{{ $event->google_maps_embed }}"
                class="w-full h-full border-0"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                title="Peta Lokasi {{ $event->location_name }}"
            ></iframe>
        </div>
    @endif

    @if ($event->galleries->isNotEmpty())
        <div class="flex flex-col gap-4">
            <div class="text-center">
                <span class="text-[11px] font-semibold uppercase tracking-[0.22em] text-songket-gold">Momen & Dokumentasi</span>
                <h3 class="font-serif text-2xl sm:text-3xl font-semibold mt-1">Galeri Acara</h3>
            </div>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                @foreach ($event->galleries as $photo)
                    <figure class="rounded-2xl overflow-hidden border border-songket-gold/30 aspect-4/3 bg-songket-cream/30">
                        <img src="{{ Storage::url($photo->image_path) }}" alt="{{ $photo->caption ?? $event->event_name }}" class="w-full h-full object-cover hover:scale-105 transition duration-500">
                    </figure>
                @endforeach
            </div>
        </div>
    @endif
</div>
