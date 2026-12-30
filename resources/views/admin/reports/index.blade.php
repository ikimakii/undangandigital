@extends('layouts.admin')

@section('title', 'Laporan & Statistik Kehadiran')
@section('header', 'Laporan & Statistik Kehadiran')
@section('subheader', $selectedEvent ? 'Laporan Acara: ' . $selectedEvent->event_name : 'Rekapitulasi seluruh acara dan konfirmasi penerima undangan.')

@section('actions')
    <a href="{{ route('admin.reports.excel', ['event_id' => $selectedEvent?->id]) }}"
       class="rounded-xl border border-sriwijaya-emerald/35 bg-sriwijaya-emerald/10 px-3.5 py-2 text-xs font-semibold text-sriwijaya-emerald hover:bg-sriwijaya-emerald/15">
        Export Excel (.xlsx)
    </a>
    <a href="{{ route('admin.reports.pdf', ['event_id' => $selectedEvent?->id]) }}"
       class="rounded-xl bg-songket-maroon px-4 py-2 text-xs font-semibold text-songket-ivory hover:bg-songket-maroon-dark">
        Export PDF
    </a>
@endsection

@section('content')
<form method="GET" action="{{ route('admin.reports.index') }}" class="rounded-2xl bg-songket-ivory border border-songket-brown/10 p-4 flex flex-col sm:flex-row items-center gap-3">
    <label class="text-xs font-semibold uppercase tracking-wider text-songket-brown/70 shrink-0">Filter Acara:</label>
    <select name="event_id" class="grow w-full rounded-xl border border-songket-brown/15 bg-white px-3.5 py-2 text-sm">
        <option value="">Seluruh Acara ({{ $events->count() }} Acara)</option>
        @foreach ($events as $ev)
            <option value="{{ $ev->id }}" @selected($selectedEvent?->id === $ev->id)>
                {{ $ev->event_name }} ({{ $ev->event_date->translatedFormat('d M Y') }})
            </option>
        @endforeach
    </select>
    <button type="submit" class="w-full sm:w-auto rounded-xl bg-songket-brown px-5 py-2 text-xs font-semibold text-songket-ivory cursor-pointer">Tampilkan</button>
</form>

<div class="grid grid-cols-2 md:grid-cols-3 xl:grid-cols-6 gap-3.5">
    <div class="rounded-2xl bg-songket-ivory border border-songket-brown/10 p-4">
        <span class="text-[11px] font-semibold uppercase tracking-wider text-songket-brown/55">Total Penerima</span>
        <p class="font-display text-2xl font-semibold text-songket-brown mt-1">{{ number_format($reportStats['total_recipients']) }}</p>
    </div>
    <div class="rounded-2xl bg-songket-ivory border border-songket-brown/10 p-4">
        <span class="text-[11px] font-semibold uppercase tracking-wider text-songket-brown/55">Telah Dibuka</span>
        <p class="font-display text-2xl font-semibold text-songket-brown mt-1">{{ number_format($reportStats['opened_invitations']) }}</p>
    </div>
    <div class="rounded-2xl bg-songket-ivory border border-songket-brown/10 p-4">
        <span class="text-[11px] font-semibold uppercase tracking-wider text-songket-brown/55">Konfirmasi RSVP</span>
        <p class="font-display text-2xl font-semibold text-sriwijaya-emerald mt-1">{{ number_format($reportStats['confirmed_rsvps']) }}</p>
    </div>
    <div class="rounded-2xl bg-songket-maroon text-songket-ivory p-4">
        <span class="text-[11px] font-semibold uppercase tracking-wider text-songket-gold-light">Tamu Akan Hadir</span>
        <p class="font-display text-2xl font-semibold mt-1">{{ number_format($reportStats['attending_guests']) }}</p>
    </div>
    <div class="rounded-2xl bg-songket-ivory border border-songket-brown/10 p-4">
        <span class="text-[11px] font-semibold uppercase tracking-wider text-songket-brown/55">Tidak Hadir</span>
        <p class="font-display text-2xl font-semibold text-red-900 mt-1">{{ number_format($reportStats['not_attending_rsvps']) }}</p>
    </div>
    <div class="rounded-2xl bg-songket-ivory border border-songket-brown/10 p-4">
        <span class="text-[11px] font-semibold uppercase tracking-wider text-songket-brown/55">Belum Konfirmasi</span>
        <p class="font-display text-2xl font-semibold text-amber-800 mt-1">{{ number_format($reportStats['unconfirmed_count']) }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    <div class="lg:col-span-5 rounded-2xl bg-songket-ivory border border-songket-brown/10 p-6 flex flex-col gap-4">
        <div>
            <h2 class="font-display text-lg text-songket-brown">Belum Memberikan Konfirmasi ({{ $unconfirmedInvitations->count() }})</h2>
            <p class="text-xs text-songket-brown/60">Daftar penerima yang belum mengisi formulir RSVP.</p>
        </div>

        @if ($unconfirmedInvitations->isEmpty())
            <div class="rounded-xl border border-dashed border-songket-brown/20 p-6 text-center text-xs text-songket-brown/65">
                Seluruh penerima telah memberikan konfirmasi RSVP.
            </div>
        @else
            <div class="flex flex-col gap-2.5 max-h-96 overflow-y-auto pr-1">
                @foreach ($unconfirmedInvitations as $inv)
                    <div class="rounded-xl border border-songket-brown/10 bg-white p-3 flex items-center justify-between gap-2 text-xs">
                        <div class="min-w-0">
                            <p class="font-semibold text-songket-brown truncate">{{ $inv->guest?->name }}</p>
                            <p class="text-[11px] text-songket-brown/60 truncate">{{ $inv->event?->event_name }} · <span class="font-mono">{{ $inv->unique_code }}</span></p>
                        </div>
                        <span class="shrink-0 rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $inv->opened_at ? 'bg-amber-500/15 text-amber-800' : 'bg-songket-brown/10 text-songket-brown/70' }}">
                            {{ $inv->opened_at ? 'Sudah Buka' : 'Belum Buka' }}
                        </span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    <div class="lg:col-span-7 rounded-2xl bg-songket-ivory border border-songket-brown/10 p-6 flex flex-col gap-4">
        <div>
            <h2 class="font-display text-lg text-songket-brown">Rekapitulasi Lengkap Penerima & Kehadiran</h2>
            <p class="text-xs text-songket-brown/60">Detail status kunjungan dan konfirmasi tiap kode undangan.</p>
        </div>

        <div class="overflow-x-auto rounded-xl border border-songket-brown/10 bg-white">
            <table class="min-w-full divide-y divide-songket-brown/10 text-xs">
                <thead class="bg-songket-cream/50 text-[11px] uppercase tracking-wider text-songket-brown/75">
                    <tr>
                        <th class="px-3.5 py-2.5 text-left">Penerima</th>
                        <th class="px-3.5 py-2.5 text-left">Kode</th>
                        <th class="px-3.5 py-2.5 text-left">Kunjungan</th>
                        <th class="px-3.5 py-2.5 text-left">Status RSVP</th>
                        <th class="px-3.5 py-2.5 text-right">Tamu Hadir</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-songket-brown/8">
                    @forelse ($invitations as $inv)
                        <tr>
                            <td class="px-3.5 py-2.5">
                                <p class="font-semibold text-songket-brown">{{ $inv->guest?->name }}</p>
                                <p class="text-[11px] text-songket-brown/55">{{ $inv->guest?->category }}</p>
                            </td>
                            <td class="px-3.5 py-2.5 font-mono text-[11px] text-songket-maroon">{{ $inv->unique_code }}</td>
                            <td class="px-3.5 py-2.5">{{ $inv->opened_at ? $inv->visit_count . 'x dibuka' : 'Belum dibuka' }}</td>
                            <td class="px-3.5 py-2.5">
                                @if ($inv->rsvp)
                                    <span class="font-semibold {{ $inv->rsvp->status === 'attending' ? 'text-sriwijaya-emerald' : ($inv->rsvp->status === 'not_attending' ? 'text-red-900' : 'text-amber-800') }}">
                                        {{ $inv->rsvp->status_label }}
                                    </span>
                                @else
                                    <span class="text-songket-brown/50">Belum Konfirmasi</span>
                                @endif
                            </td>
                            <td class="px-3.5 py-2.5 text-right font-semibold">
                                {{ $inv->rsvp && $inv->rsvp->status === 'attending' ? $inv->rsvp->total_guests : 0 }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-songket-brown/60">Belum ada data undangan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
