@extends('layouts.admin')

@section('title', 'Penerima & Kode Unik')
@section('header', 'Manajemen Penerima & Kode Undangan')
@section('subheader', 'Kelola seluruh tamu lintas acara, salin tautan kode unik, dan pantau pengiriman manual.')

@section('actions')
    <a href="{{ route('admin.guests.template-excel') }}" class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2 text-xs font-semibold text-songket-brown">
        Template Excel
    </a>
@endsection

@section('content')
<div class="flex flex-col gap-5"
     x-data="{
        copyLink(url) {
            navigator.clipboard.writeText(url).then(() => window.songketToast('Link undangan berhasil disalin'));
        }
     }">

    @if ($events->isNotEmpty())
    <form method="POST" action="{{ route('admin.guests.store') }}" class="rounded-2xl bg-songket-ivory border border-songket-brown/10 p-5 flex flex-col gap-3.5">
        <h2 class="font-display text-base text-songket-brown">Tambah Cepat Penerima Baru</h2>
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-6 gap-3">
            <select name="event_id" required class="sm:col-span-2 rounded-xl border border-songket-brown/20 bg-white px-3 py-2 text-xs">
                @foreach ($events as $ev)
                    <option value="{{ $ev->id }}" @selected(request('event_id') == $ev->id)>{{ $ev->event_name }}</option>
                @endforeach
            </select>
            <input type="text" name="name" required placeholder="Nama Penerima" class="sm:col-span-2 rounded-xl border border-songket-brown/20 bg-white px-3 py-2 text-xs">
            <input type="text" name="category" value="Umum" placeholder="Kategori (VIP/Keluarga)" class="rounded-xl border border-songket-brown/20 bg-white px-3 py-2 text-xs">
            <button type="submit" class="rounded-xl bg-songket-maroon px-4 py-2 text-xs font-semibold text-songket-ivory cursor-pointer">+ Buat Link Unik</button>
        </div>
    </form>
    @endif

    <form method="GET" action="{{ route('admin.guests.index') }}" class="rounded-2xl bg-songket-ivory border border-songket-brown/10 p-4 grid grid-cols-1 sm:grid-cols-5 gap-2.5">
        <select name="event_id" class="rounded-xl border border-songket-brown/15 bg-white px-3 py-2 text-xs">
            <option value="">Semua Acara</option>
            @foreach ($events as $ev)
                <option value="{{ $ev->id }}" @selected(request('event_id') == $ev->id)>{{ $ev->event_name }}</option>
            @endforeach
        </select>
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau kode unik..." class="rounded-xl border border-songket-brown/15 bg-white px-3 py-2 text-xs">
        <select name="category" class="rounded-xl border border-songket-brown/15 bg-white px-3 py-2 text-xs">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        <select name="delivery" class="rounded-xl border border-songket-brown/15 bg-white px-3 py-2 text-xs">
            <option value="">Semua Status Kirim</option>
            <option value="pending" @selected(request('delivery') === 'pending')>Belum Dikirim</option>
            <option value="sent" @selected(request('delivery') === 'sent')>Sudah Dikirim</option>
        </select>
        <button type="submit" class="rounded-xl bg-songket-brown px-4 py-2 text-xs font-semibold text-songket-ivory cursor-pointer">Terapkan Filter</button>
    </form>

    <div class="overflow-x-auto rounded-2xl border border-songket-brown/10 bg-songket-ivory">
        <table class="min-w-full divide-y divide-songket-brown/10 text-xs">
            <thead class="bg-songket-cream/50 text-[11px] uppercase tracking-wider text-songket-brown/75">
                <tr>
                    <th class="px-4 py-3 text-left">Penerima</th>
                    <th class="px-4 py-3 text-left">Acara</th>
                    <th class="px-4 py-3 text-left">Kode & Link Unik</th>
                    <th class="px-4 py-3 text-left">Pengiriman & Kunjungan</th>
                    <th class="px-4 py-3 text-left">RSVP</th>
                    <th class="px-4 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-songket-brown/8 bg-white">
                @forelse ($guests as $guest)
                    @php
                        $inv = $guest->invitation;
                        $rsvp = $inv?->rsvp;
                    @endphp
                    <tr>
                        <td class="px-4 py-3">
                            <p class="font-semibold text-songket-brown">{{ $guest->name }}</p>
                            <p class="text-[11px] text-songket-brown/60">{{ $guest->category }} {{ $guest->address_or_institution ? '· ' . $guest->address_or_institution : '' }}</p>
                        </td>
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.events.show', $guest->event_id) }}" class="font-medium text-songket-maroon hover:underline">{{ $guest->event->event_name }}</a>
                        </td>
                        <td class="px-4 py-3">
                            @if ($inv)
                                <span class="font-mono font-semibold text-songket-brown">{{ $inv->unique_code }}</span>
                                <button type="button" @click="copyLink({{ Js::from($inv->personal_url) }})" class="ml-2 rounded border border-songket-gold/60 bg-songket-cream/40 px-2 py-0.5 text-[11px] font-semibold text-songket-maroon cursor-pointer">
                                    Salin Link
                                </button>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            @if ($inv)
                                <span class="font-medium {{ $inv->delivery_status === 'sent' ? 'text-sriwijaya-emerald' : 'text-songket-brown/60' }}">
                                    {{ $inv->delivery_status === 'sent' ? 'Sudah Dikirim' : 'Belum Dikirim' }}
                                </span>
                                <span class="text-songket-brown/50"> · {{ $inv->visit_count }} kunjungan</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            {{ $rsvp ? $rsvp->status_label . ($rsvp->status === 'attending' ? " ({$rsvp->total_guests})" : '') : 'Belum Konfirmasi' }}
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="inline-flex items-center gap-1.5">
                                @if ($inv)
                                    <form method="POST" action="{{ route('admin.invitations.toggle-sent', $inv) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded border border-songket-brown/15 px-2 py-1 text-[11px] cursor-pointer">
                                            {{ $inv->delivery_status === 'sent' ? 'Batal' : 'Terkirim' }}
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.guests.edit', $guest) }}" class="rounded border border-songket-brown/15 px-2 py-1 text-[11px]">Ubah</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-songket-brown/60">Belum ada data penerima undangan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $guests->links() }}</div>
</div>
@endsection
