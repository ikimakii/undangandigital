@extends('layouts.admin')

@section('title', $event->event_name)
@section('header', $event->event_name)
@section('subheader', $event->event_type_label . ' · ' . $event->event_date->translatedFormat('l, d F Y H:i') . ' WIB · Tema ' . $event->template->name)

@section('actions')
    <a href="{{ route('admin.events.preview', $event) }}" target="_blank" class="rounded-xl border border-songket-gold/60 bg-songket-cream/60 px-3.5 py-2 text-xs font-semibold text-songket-maroon hover:bg-songket-cream">
        Preview Undangan
    </a>
    <a href="{{ route('admin.events.edit', $event) }}" class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2 text-xs font-semibold text-songket-brown hover:bg-songket-cream/30">
        Ubah Acara
    </a>
@endsection

@section('content')
<div class="grid grid-cols-2 sm:grid-cols-5 gap-3.5">
    <div class="rounded-2xl bg-songket-ivory border border-songket-brown/10 p-4">
        <span class="text-[11px] font-semibold uppercase tracking-wider text-songket-brown/55">Total Penerima</span>
        <p class="font-display text-2xl font-semibold text-songket-brown mt-1">{{ $eventStats['guests'] }}</p>
    </div>
    <div class="rounded-2xl bg-songket-ivory border border-songket-brown/10 p-4">
        <span class="text-[11px] font-semibold uppercase tracking-wider text-songket-brown/55">Sudah Dikirim</span>
        <p class="font-display text-2xl font-semibold text-songket-brown mt-1">{{ $eventStats['sent'] }}</p>
    </div>
    <div class="rounded-2xl bg-songket-ivory border border-songket-brown/10 p-4">
        <span class="text-[11px] font-semibold uppercase tracking-wider text-songket-brown/55">Sudah Dibuka</span>
        <p class="font-display text-2xl font-semibold text-songket-brown mt-1">{{ $eventStats['opened'] }}</p>
    </div>
    <div class="rounded-2xl bg-songket-ivory border border-songket-brown/10 p-4">
        <span class="text-[11px] font-semibold uppercase tracking-wider text-songket-brown/55">Total RSVP</span>
        <p class="font-display text-2xl font-semibold text-sriwijaya-emerald mt-1">{{ $eventStats['rsvps'] }}</p>
    </div>
    <div class="col-span-2 sm:col-span-1 rounded-2xl bg-songket-maroon text-songket-ivory p-4">
        <span class="text-[11px] font-semibold uppercase tracking-wider text-songket-gold-light">Tamu Hadir</span>
        <p class="font-display text-2xl font-semibold mt-1">{{ $eventStats['attending_pax'] }} <span class="text-xs font-sans font-normal">Orang</span></p>
    </div>
</div>

<div class="rounded-2xl bg-songket-ivory border border-songket-brown/10 p-6 flex flex-col gap-4">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <h2 class="font-display text-lg text-songket-brown">Detail & Tema Acara</h2>
            <p class="text-xs text-songket-brown/60">{{ $event->location_name }} — {{ $event->location_address }}</p>
        </div>
        <div class="flex flex-wrap items-center gap-2">
            @foreach ($templates as $tpl)
                <a href="{{ route('admin.events.preview', ['event' => $event, 'template' => $tpl->slug]) }}" target="_blank"
                   class="rounded-lg border px-2.5 py-1 text-[11px] font-medium transition {{ $event->invitation_template_id === $tpl->id ? 'border-songket-maroon bg-songket-maroon text-songket-ivory' : 'border-songket-brown/15 bg-white text-songket-brown hover:border-songket-gold' }}">
                    Preview: {{ $tpl->name }}
                </a>
            @endforeach
        </div>
    </div>

    @if(Route::has('admin.guests.store'))
        @include('admin.guests._event_panel')
    @endif
</div>

<div class="flex items-center justify-between pt-2">
    <a href="{{ route('admin.events.index') }}" class="text-xs font-semibold text-songket-brown/70 hover:text-songket-maroon">&larr; Kembali ke Daftar Acara</a>
    <form method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('Hapus acara beserta seluruh data penerima dan RSVP?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="rounded-xl border border-red-900/20 bg-red-50 px-4 py-2 text-xs font-semibold text-red-900 hover:bg-red-100 cursor-pointer">
            Hapus Acara Ini
        </button>
    </form>
</div>
@endsection
