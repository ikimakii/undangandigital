@extends('layouts.admin')

@section('title', 'Manajemen Acara')
@section('header', 'Manajemen Acara')
@section('subheader', 'Kelola acara pernikahan, syukuran, wisuda, seminar, maupun acara resmi instansi.')

@section('actions')
    <a href="{{ route('admin.events.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-songket-maroon px-4 py-2.5 text-xs font-semibold text-songket-ivory hover:bg-songket-maroon-dark transition">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14M5 12h14"/></svg>
        <span>Tambah Acara</span>
    </a>
@endsection

@section('content')
<form method="GET" action="{{ route('admin.events.index') }}" class="rounded-2xl bg-songket-ivory border border-songket-brown/10 p-4 flex flex-col sm:flex-row gap-3">
    <input
        type="text"
        name="q"
        value="{{ request('q') }}"
        placeholder="Cari nama acara atau penyelenggara..."
        class="grow rounded-xl border border-songket-brown/15 bg-white px-3.5 py-2 text-sm focus:border-songket-maroon focus:outline-none"
    >
    <select name="type" class="rounded-xl border border-songket-brown/15 bg-white px-3.5 py-2 text-sm focus:border-songket-maroon focus:outline-none">
        <option value="">Semua Jenis Acara</option>
        @foreach (\App\Models\Event::EVENT_TYPES as $key => $label)
            <option value="{{ $key }}" @selected(request('type') === $key)>{{ $label }}</option>
        @endforeach
    </select>
    <button type="submit" class="rounded-xl bg-songket-brown px-4 py-2 text-xs font-semibold text-songket-ivory cursor-pointer">Filter</button>
</form>

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    @forelse ($events as $event)
        <div class="rounded-2xl bg-songket-ivory border border-songket-brown/10 p-6 flex flex-col justify-between gap-5">
            <div class="flex flex-col gap-3">
                <div class="flex items-center justify-between gap-2">
                    <span class="rounded-full bg-songket-cream px-3 py-1 text-xs font-semibold text-songket-maroon">{{ $event->event_type_label }}</span>
                    <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold {{ $event->is_active ? 'bg-sriwijaya-emerald/12 text-sriwijaya-emerald' : 'bg-songket-brown/10 text-songket-brown/70' }}">
                        {{ $event->is_active ? 'Aktif Dipublikasikan' : 'Nonaktif / Draf' }}
                    </span>
                </div>

                <div>
                    <h2 class="font-display text-xl text-songket-brown">{{ $event->event_name }}</h2>
                    <p class="text-xs text-songket-brown/65 mt-0.5">Penyelenggara: {{ $event->organizer_name }}</p>
                </div>

                <div class="text-xs text-songket-brown/75 flex flex-col gap-1 border-t border-songket-brown/10 pt-3">
                    <p><span class="font-semibold">Waktu:</span> {{ $event->event_date->translatedFormat('l, d F Y · H:i') }} WIB</p>
                    <p><span class="font-semibold">Lokasi:</span> {{ $event->location_name }}</p>
                    <p><span class="font-semibold">Tema:</span> {{ $event->template->name }}</p>
                </div>
            </div>

            <div class="flex flex-col gap-3 border-t border-songket-brown/10 pt-4">
                <div class="grid grid-cols-4 gap-2 text-center text-xs bg-white rounded-xl p-2.5 border border-songket-brown/8">
                    <div>
                        <span class="block font-semibold text-songket-brown">{{ $event->invitations_count }}</span>
                        <span class="text-[11px] text-songket-brown/60">Undangan</span>
                    </div>
                    <div>
                        <span class="block font-semibold text-songket-brown">{{ $event->sent_count }}</span>
                        <span class="text-[11px] text-songket-brown/60">Terkirim</span>
                    </div>
                    <div>
                        <span class="block font-semibold text-songket-brown">{{ $event->opened_count }}</span>
                        <span class="text-[11px] text-songket-brown/60">Dibuka</span>
                    </div>
                    <div>
                        <span class="block font-semibold text-sriwijaya-emerald">{{ $event->rsvps_count }}</span>
                        <span class="text-[11px] text-songket-brown/60">RSVP</span>
                    </div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div class="flex items-center gap-2">
                        <a href="{{ route('admin.events.show', $event) }}" class="rounded-xl bg-songket-maroon px-3.5 py-2 text-xs font-semibold text-songket-ivory hover:bg-songket-maroon-dark">Kelola & Tamu</a>
                        <a href="{{ route('admin.events.edit', $event) }}" class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2 text-xs font-medium text-songket-brown hover:bg-songket-cream/40">Ubah</a>
                    </div>
                    <a href="{{ route('admin.events.preview', $event) }}" target="_blank" class="rounded-xl border border-songket-gold/60 bg-songket-cream/50 px-3.5 py-2 text-xs font-semibold text-songket-maroon hover:bg-songket-cream">
                        Preview Undangan
                    </a>
                </div>
            </div>
        </div>
    @empty
        <div class="md:col-span-2 rounded-2xl border border-dashed border-songket-brown/20 bg-songket-ivory p-12 text-center flex flex-col items-center gap-3">
            <h3 class="font-display text-lg text-songket-brown">Belum Ada Acara</h3>
            <p class="text-sm text-songket-brown/65 max-w-md">Mulai buat acara pertama Anda, pilih salah satu dari 5 tema budaya Palembang, dan hasilkan kode unik untuk setiap tamu.</p>
            <a href="{{ route('admin.events.create') }}" class="rounded-xl bg-songket-maroon px-4 py-2.5 text-xs font-semibold text-songket-ivory">Buat Acara Sekarang</a>
        </div>
    @endforelse
</div>

<div>
    {{ $events->links() }}
</div>
@endsection
