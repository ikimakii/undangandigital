@extends('layouts.admin')

@section('title', 'Ubah Acara')
@section('header', 'Ubah Informasi Acara')
@section('subheader', $event->event_name)

@section('actions')
    <a href="{{ route('admin.events.preview', $event) }}" target="_blank" class="rounded-xl border border-songket-gold/60 bg-songket-cream/60 px-4 py-2 text-xs font-semibold text-songket-maroon">
        Preview Undangan
    </a>
@endsection

@section('content')
<form method="POST" action="{{ route('admin.events.update', $event) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    @include('admin.events._form', ['event' => $event])
</form>

@if ($event->galleries->isNotEmpty())
<div class="rounded-2xl bg-songket-ivory border border-songket-brown/10 p-6 flex flex-col gap-4">
    <h3 class="font-display text-base text-songket-brown">Galeri Tersimpan ({{ $event->galleries->count() }} Foto)</h3>
    <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-6 gap-3">
        @foreach ($event->galleries as $gallery)
            <div class="rounded-xl border border-songket-brown/10 bg-white p-2 flex flex-col gap-2">
                <img src="{{ Storage::url($gallery->image_path) }}" alt="Galeri" class="h-24 w-full object-cover rounded-lg">
                <form method="POST" action="{{ route('admin.events.galleries.destroy', [$event, $gallery]) }}">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full rounded-lg bg-red-50 py-1 text-[11px] font-semibold text-red-900 hover:bg-red-100 cursor-pointer">Hapus Foto</button>
                </form>
            </div>
        @endforeach
    </div>
</div>
@endif
@endsection
