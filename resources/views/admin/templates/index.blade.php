@extends('layouts.admin')

@section('title', 'Manajemen Tema Undangan Palembang')
@section('header', 'Koleksi Tema Desain Khas Palembang')
@section('subheader', 'Lima arsitektur desain eksklusif yang mengangkat kemewahan Songket, Rumah Limas, Sriwijaya, dan Jembatan Ampera.')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
    @foreach ($templates as $template)
        <div class="rounded-2xl bg-songket-ivory border border-songket-brown/10 overflow-hidden flex flex-col justify-between">
            <div>
                <div class="h-36 p-5 flex flex-col justify-between relative overflow-hidden" style="background-color: {{ $template->primary_color }}">
                    <div class="flex items-center justify-between relative z-10">
                        <span class="rounded-full px-3 py-1 text-[11px] font-semibold" style="background-color: {{ $template->bg_color }}; color: {{ $template->primary_color }}">
                            {{ $template->recommended_for }}
                        </span>
                        <span class="text-xs font-medium text-white/80">{{ $template->events_count }} Acara</span>
                    </div>
                    <div class="relative z-10">
                        <p class="font-display text-xl text-white">{{ $template->name }}</p>
                        <p class="text-[11px] tracking-widest uppercase" style="color: {{ $template->secondary_color }}">{{ $template->slug }}</p>
                    </div>
                </div>

                <div class="p-5 flex flex-col gap-3">
                    <p class="text-xs leading-relaxed text-songket-brown/75">{{ $template->description }}</p>
                    <div class="flex items-center gap-2 text-xs text-songket-brown/65">
                        <span>Palet:</span>
                        <span class="w-4 h-4 rounded-full border border-black/15" style="background-color: {{ $template->primary_color }}"></span>
                        <span class="w-4 h-4 rounded-full border border-black/15" style="background-color: {{ $template->secondary_color }}"></span>
                        <span class="w-4 h-4 rounded-full border border-black/15" style="background-color: {{ $template->bg_color }}"></span>
                    </div>
                </div>
            </div>

            @if ($events->isNotEmpty())
                <div class="p-5 pt-0 flex flex-col gap-2.5 border-t border-songket-brown/10 mt-2">
                    <form method="POST" action="{{ route('admin.templates.apply', $template) }}" class="flex flex-col gap-2 pt-3">
                        @csrf
                        <label class="text-[11px] font-semibold uppercase tracking-wider text-songket-brown/65">Terapkan atau Preview pada Acara:</label>
                        <div class="flex items-center gap-2">
                            <select name="event_id" x-data x-ref="evSelect" class="grow rounded-lg border border-songket-brown/20 bg-white px-2.5 py-1.5 text-xs">
                                @foreach ($events as $ev)
                                    <option value="{{ $ev->id }}">{{ $ev->event_name }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="rounded-lg bg-songket-maroon px-3 py-1.5 text-xs font-semibold text-songket-ivory cursor-pointer">Pakai</button>
                        </div>
                    </form>
                    <a href="{{ route('admin.events.preview', ['event' => $events->first(), 'template' => $template->slug]) }}" target="_blank"
                       class="w-full text-center rounded-lg border border-songket-gold/60 bg-songket-cream/50 py-1.5 text-xs font-semibold text-songket-maroon hover:bg-songket-cream">
                        Preview dengan Acara Terbaru
                    </a>
                </div>
            @endif
        </div>
    @endforeach
</div>
@endsection
