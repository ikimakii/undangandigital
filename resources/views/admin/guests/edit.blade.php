@extends('layouts.admin')

@section('title', 'Ubah Data Penerima')
@section('header', 'Ubah Data Penerima Undangan')
@section('subheader', $guest->name . ' · Kode: ' . ($guest->invitation->unique_code ?? '-'))

@section('content')
<div class="max-w-2xl rounded-2xl bg-songket-ivory border border-songket-brown/10 p-6 flex flex-col gap-5">
    <form method="POST" action="{{ route('admin.guests.update', $guest) }}" class="flex flex-col gap-4">
        @csrf
        @method('PUT')

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Acara</label>
            <select name="event_id" required class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2.5 text-sm">
                @foreach ($events as $ev)
                    <option value="{{ $ev->id }}" @selected(old('event_id', $guest->event_id) == $ev->id)>{{ $ev->event_name }}</option>
                @endforeach
            </select>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Nama Penerima</label>
            <input type="text" name="name" required value="{{ old('name', $guest->name) }}" class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2.5 text-sm">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Kategori Tamu</label>
                <input type="text" name="category" value="{{ old('category', $guest->category) }}" class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2.5 text-sm">
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Nomor WhatsApp</label>
                <input type="text" name="whatsapp" value="{{ old('whatsapp', $guest->whatsapp) }}" class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2 flex flex-col gap-1.5">
                <label class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Alamat / Instansi</label>
                <input type="text" name="address_or_institution" value="{{ old('address_or_institution', $guest->address_or_institution) }}" class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2.5 text-sm">
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Kuota Tamu</label>
                <input type="number" name="allocated_pax" min="1" max="20" value="{{ old('allocated_pax', $guest->allocated_pax) }}" class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <div class="flex items-center justify-between pt-3 border-t border-songket-brown/10">
            <a href="{{ route('admin.events.show', $guest->event_id) }}" class="text-xs font-semibold text-songket-brown/70 hover:underline">&larr; Kembali</a>
            <button type="submit" class="rounded-xl bg-songket-maroon px-5 py-2.5 text-xs font-semibold text-songket-ivory cursor-pointer">Simpan Perubahan</button>
        </div>
    </form>

    @if ($guest->invitation)
        <div class="border-t border-songket-brown/10 pt-4 flex items-center justify-between text-xs">
            <div>
                <p class="font-semibold text-songket-brown">Kode Undangan Saat Ini: <span class="font-mono text-songket-maroon">{{ $guest->invitation->unique_code }}</span></p>
                <p class="text-songket-brown/60">{{ $guest->invitation->personal_url }}</p>
            </div>
            <form method="POST" action="{{ route('admin.invitations.regenerate-code', $guest->invitation) }}">
                @csrf
                @method('PATCH')
                <button type="submit" class="rounded-lg border border-songket-gold/60 bg-songket-cream/50 px-3 py-1.5 font-semibold text-songket-maroon cursor-pointer">
                    Acak Ulang Kode
                </button>
            </form>
        </div>
    @endif
</div>
@endsection
