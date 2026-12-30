@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('header', 'Ringkasan Undangan & Kehadiran')
@section('subheader', 'Pantau distribusi kode undangan personal, kunjungan penerima, dan konfirmasi RSVP secara real-time.')

@section('actions')
    <a href="{{ route('admin.events.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-songket-maroon px-4 py-2.5 text-xs font-semibold text-songket-ivory shadow-xs hover:bg-songket-maroon-dark transition">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M12 5v14M5 12h14"/>
        </svg>
        <span>Buat Acara Baru</span>
    </a>
@endsection

@section('content')
<div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
    <div class="rounded-2xl bg-songket-ivory border border-songket-brown/10 p-5 flex flex-col gap-3">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold uppercase tracking-wider text-songket-brown/60">Total Undangan</span>
            <span class="w-8 h-8 rounded-lg bg-songket-maroon/10 text-songket-maroon flex items-center justify-center">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
            </span>
        </div>
        <p class="font-display text-3xl font-semibold text-songket-brown">{{ number_format($stats['total_invitations']) }}</p>
        <p class="text-xs text-songket-brown/65">Dari {{ $stats['active_events'] }} acara aktif (total {{ $stats['total_events'] }} acara)</p>
    </div>

    <div class="rounded-2xl bg-songket-ivory border border-songket-brown/10 p-5 flex flex-col gap-3">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold uppercase tracking-wider text-songket-brown/60">Sudah Dikirim</span>
            <span class="w-8 h-8 rounded-lg bg-songket-gold/15 text-songket-brown flex items-center justify-center">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="m22 2-7 20-4-9-9-4Z"/><path d="M22 2 11 13"/></svg>
            </span>
        </div>
        <p class="font-display text-3xl font-semibold text-songket-brown">{{ number_format($stats['sent_invitations']) }}</p>
        <p class="text-xs text-songket-brown/65">
            {{ $stats['total_invitations'] > 0 ? round(($stats['sent_invitations'] / $stats['total_invitations']) * 100) : 0 }}% tautan unik telah dibagikan
        </p>
    </div>

    <div class="rounded-2xl bg-songket-ivory border border-songket-brown/10 p-5 flex flex-col gap-3">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold uppercase tracking-wider text-songket-brown/60">Sudah Membuka</span>
            <span class="w-8 h-8 rounded-lg bg-sriwijaya-emerald/12 text-sriwijaya-emerald flex items-center justify-center">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
            </span>
        </div>
        <p class="font-display text-3xl font-semibold text-songket-brown">{{ number_format($stats['opened_invitations']) }}</p>
        <p class="text-xs text-songket-brown/65">Penerima yang telah membuka halaman undangan</p>
    </div>

    <div class="rounded-2xl bg-songket-ivory border border-songket-brown/10 p-5 flex flex-col gap-3">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold uppercase tracking-wider text-songket-brown/60">Konfirmasi RSVP</span>
            <span class="w-8 h-8 rounded-lg bg-songket-maroon/10 text-songket-maroon flex items-center justify-center">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M9 11l3 3L22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
            </span>
        </div>
        <p class="font-display text-3xl font-semibold text-songket-brown">{{ number_format($stats['total_rsvps']) }}</p>
        <p class="text-xs text-songket-brown/65">
            Hadir: {{ $stats['attending_rsvps'] }} · Tidak Hadir: {{ $stats['not_attending_rsvps'] }} · Ragu: {{ $stats['uncertain_rsvps'] }}
        </p>
    </div>

    <div class="rounded-2xl bg-songket-maroon text-songket-ivory border border-songket-gold/40 p-5 flex flex-col gap-3">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold uppercase tracking-wider text-songket-gold-light">Estimasi Tamu Hadir</span>
            <span class="w-8 h-8 rounded-lg bg-songket-gold/20 text-songket-gold-light flex items-center justify-center">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/></svg>
            </span>
        </div>
        <p class="font-display text-3xl font-semibold text-songket-ivory">{{ number_format($stats['attending_guests_sum']) }} <span class="text-sm font-sans font-normal text-songket-cream/80">Orang</span></p>
        <p class="text-xs text-songket-cream/80">Akumulasi jumlah tamu dari konfirmasi hadir</p>
    </div>

    <div class="rounded-2xl bg-songket-ivory border border-songket-brown/10 p-5 flex flex-col gap-3">
        <div class="flex items-center justify-between">
            <span class="text-xs font-semibold uppercase tracking-wider text-songket-brown/60">Acara Sedang Aktif</span>
            <span class="w-8 h-8 rounded-lg bg-sriwijaya-emerald/12 text-sriwijaya-emerald flex items-center justify-center">
                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="10"/><path d="M12 6v6l4 2"/></svg>
            </span>
        </div>
        <p class="font-display text-3xl font-semibold text-songket-brown">{{ number_format($stats['active_events']) }}</p>
        <p class="text-xs text-songket-brown/65">Tautan undangan terbuka untuk publik</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-7 rounded-2xl bg-songket-ivory border border-songket-brown/10 p-6 flex flex-col gap-4">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-display text-lg text-songket-brown">Ringkasan Undangan Aktif</h2>
                <p class="text-xs text-songket-brown/60">Daftar acara yang sedang dipublikasikan</p>
            </div>
            <a href="{{ route('admin.events.index') }}" class="text-xs font-semibold text-songket-maroon hover:underline">Lihat Semua</a>
        </div>

        @if ($activeEvents->isEmpty())
            <div class="rounded-xl border border-dashed border-songket-brown/20 p-8 text-center flex flex-col items-center gap-3">
                <p class="text-sm text-songket-brown/70">Belum ada acara aktif yang dibuat.</p>
                <a href="{{ route('admin.events.create') }}" class="rounded-lg bg-songket-maroon px-4 py-2 text-xs font-semibold text-songket-ivory">Buat Acara Pertama</a>
            </div>
        @else
            <div class="flex flex-col gap-3">
                @foreach ($activeEvents as $event)
                    <div class="rounded-xl border border-songket-brown/10 bg-white p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="flex flex-col gap-1">
                            <div class="flex items-center gap-2">
                                <span class="rounded-full bg-songket-cream px-2.5 py-0.5 text-[11px] font-semibold text-songket-maroon">{{ $event->event_type_label }}</span>
                                <span class="text-xs text-songket-brown/60">{{ $event->template->name }}</span>
                            </div>
                            <a href="{{ route('admin.events.show', $event) }}" class="font-semibold text-songket-brown hover:text-songket-maroon transition">
                                {{ $event->event_name }}
                            </a>
                            <p class="text-xs text-songket-brown/65">{{ $event->event_date->translatedFormat('d F Y, H:i') }} WIB · {{ $event->location_name }}</p>
                        </div>

                        <div class="flex items-center gap-4 text-xs">
                            <div class="text-center">
                                <span class="block font-semibold text-songket-brown">{{ $event->invitations_count }}</span>
                                <span class="text-songket-brown/55">Tamu</span>
                            </div>
                            <div class="text-center">
                                <span class="block font-semibold text-songket-brown">{{ $event->opened_count }}</span>
                                <span class="text-songket-brown/55">Dibuka</span>
                            </div>
                            <div class="text-center">
                                <span class="block font-semibold text-sriwijaya-emerald">{{ $event->rsvps_count }}</span>
                                <span class="text-songket-brown/55">RSVP</span>
                            </div>
                            <a href="{{ route('admin.events.show', $event) }}" class="rounded-lg border border-songket-brown/15 px-3 py-1.5 font-medium text-songket-brown hover:bg-songket-cream/40">Kelola</a>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="lg:col-span-5 rounded-2xl bg-songket-ivory border border-songket-brown/10 p-6 flex flex-col gap-4">
        <div>
            <h2 class="font-display text-lg text-songket-brown">Konfirmasi Kehadiran Terbaru</h2>
            <p class="text-xs text-songket-brown/60">Pembaruan RSVP terkini dari penerima undangan</p>
        </div>

        @if ($recentRsvps->isEmpty())
            <div class="rounded-xl border border-dashed border-songket-brown/20 p-8 text-center text-sm text-songket-brown/65">
                Belum ada konfirmasi RSVP yang masuk.
            </div>
        @else
            <div class="flex flex-col gap-3">
                @foreach ($recentRsvps as $rsvp)
                    <div class="rounded-xl border border-songket-brown/10 bg-white p-3.5 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-songket-brown truncate">{{ $rsvp->guest_name }}</p>
                            <p class="text-xs text-songket-brown/60 truncate">{{ $rsvp->event->event_name }}</p>
                        </div>
                        <div class="text-right shrink-0">
                            @if ($rsvp->status === 'attending')
                                <span class="inline-block rounded-full bg-sriwijaya-emerald/12 px-2.5 py-0.5 text-[11px] font-semibold text-sriwijaya-emerald">Hadir ({{ $rsvp->total_guests }})</span>
                            @elseif ($rsvp->status === 'not_attending')
                                <span class="inline-block rounded-full bg-red-900/10 px-2.5 py-0.5 text-[11px] font-semibold text-red-900">Tidak Hadir</span>
                            @else
                                <span class="inline-block rounded-full bg-amber-500/15 px-2.5 py-0.5 text-[11px] font-semibold text-amber-800">Belum Pasti</span>
                            @endif
                            <p class="text-[11px] text-songket-brown/50 mt-0.5">{{ $rsvp->confirmed_at->diffForHumans() }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</div>
@endsection
