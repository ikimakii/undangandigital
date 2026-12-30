<div class="border-t border-songket-brown/10 pt-6 flex flex-col gap-5"
     x-data="{
        showAddModal: false,
        showImportModal: false,
        selectedIds: [],
        copyText(text, label) {
            navigator.clipboard.writeText(text).then(() => {
                window.songketToast(label + ' berhasil disalin');
            });
        }
     }">

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
        <div>
            <h3 class="font-display text-lg text-songket-brown">Daftar Penerima & Kode Undangan Unik</h3>
            <p class="text-xs text-songket-brown/60">Salin link personal atau pesan siap kirim untuk dibagikan secara manual kepada penerima.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <button type="button" @click="showAddModal = true" class="rounded-xl bg-songket-maroon px-3.5 py-2 text-xs font-semibold text-songket-ivory hover:bg-songket-maroon-dark cursor-pointer">
                + Tambah Penerima
            </button>
            <button type="button" @click="showImportModal = true" class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2 text-xs font-semibold text-songket-brown hover:bg-songket-cream/40 cursor-pointer">
                Import Excel
            </button>
            <a href="{{ route('admin.events.guests.export', $event) }}" class="rounded-xl border border-sriwijaya-emerald/30 bg-sriwijaya-emerald/10 px-3.5 py-2 text-xs font-semibold text-sriwijaya-emerald hover:bg-sriwijaya-emerald/15">
                Unduh Daftar (.xlsx)
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.events.show', $event) }}" class="grid grid-cols-1 sm:grid-cols-5 gap-2.5 bg-white p-3.5 rounded-xl border border-songket-brown/10">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama / kode unik..."
               class="sm:col-span-2 rounded-lg border border-songket-brown/15 px-3 py-1.5 text-xs">
        <select name="category" class="rounded-lg border border-songket-brown/15 px-3 py-1.5 text-xs">
            <option value="">Semua Kategori</option>
            @foreach ($categories as $cat)
                <option value="{{ $cat }}" @selected(request('category') === $cat)>{{ $cat }}</option>
            @endforeach
        </select>
        <select name="delivery" class="rounded-lg border border-songket-brown/15 px-3 py-1.5 text-xs">
            <option value="">Semua Pengiriman</option>
            <option value="pending" @selected(request('delivery') === 'pending')>Belum Dikirim</option>
            <option value="sent" @selected(request('delivery') === 'sent')>Sudah Dikirim</option>
        </select>
        <div class="flex gap-2">
            <select name="rsvp" class="grow rounded-lg border border-songket-brown/15 px-2.5 py-1.5 text-xs">
                <option value="">Semua RSVP</option>
                <option value="attending" @selected(request('rsvp') === 'attending')>Hadir</option>
                <option value="not_attending" @selected(request('rsvp') === 'not_attending')>Tidak Hadir</option>
                <option value="uncertain" @selected(request('rsvp') === 'uncertain')>Belum Pasti</option>
                <option value="unconfirmed" @selected(request('rsvp') === 'unconfirmed')>Belum Konfirmasi</option>
            </select>
            <button type="submit" class="rounded-lg bg-songket-brown px-3 py-1.5 text-xs font-semibold text-songket-ivory cursor-pointer">Cari</button>
        </div>
    </form>

    <div x-show="selectedIds.length > 0" x-cloak class="rounded-xl bg-songket-cream/70 border border-songket-gold/50 px-4 py-2.5 flex items-center justify-between">
        <span class="text-xs font-semibold text-songket-maroon" x-text="selectedIds.length + ' undangan dipilih'"></span>
        <form method="POST" action="{{ route('admin.invitations.bulk-mark-sent') }}">
            @csrf
            <template x-for="id in selectedIds" :key="id">
                <input type="hidden" name="invitation_ids[]" :value="id">
            </template>
            <button type="submit" class="rounded-lg bg-songket-maroon px-3 py-1.5 text-xs font-semibold text-songket-ivory cursor-pointer">
                Tandai Sudah Dikirim
            </button>
        </form>
    </div>

    <div class="overflow-x-auto rounded-xl border border-songket-brown/10 bg-white">
        <table class="min-w-full divide-y divide-songket-brown/10 text-xs">
            <thead class="bg-songket-cream/45 text-songket-brown/75 uppercase tracking-wider text-[11px]">
                <tr>
                    <th class="px-3 py-3 text-left w-8">#</th>
                    <th class="px-3.5 py-3 text-left">Penerima & Kategori</th>
                    <th class="px-3.5 py-3 text-left">Kode & Link Personal</th>
                    <th class="px-3.5 py-3 text-left">Status Kirim & Buka</th>
                    <th class="px-3.5 py-3 text-left">Status RSVP</th>
                    <th class="px-3.5 py-3 text-right">Aksi Manual</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-songket-brown/8">
                @forelse ($guests as $guest)
                    @php
                        $inv = $guest->invitation;
                        $rsvp = $inv?->rsvp;
                        $personalUrl = $inv ? $inv->personal_url : '';
                        $shareText = "Kepada Yth. {$guest->name},\n\nTanpa mengurangi rasa hormat, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara *{$event->event_name}* pada {$event->event_date->translatedFormat('l, d F Y')} di {$event->location_name}.\n\nBuka undangan digital personal Anda melalui tautan berikut:\n{$personalUrl}\n\nKode Undangan: {$inv?->unique_code}\nTerima kasih.";
                    @endphp
                    <tr class="hover:bg-songket-ivory/70">
                        <td class="px-3 py-3">
                            @if ($inv)
                                <input type="checkbox" value="{{ $inv->id }}" x-model="selectedIds" class="rounded border-songket-brown/30 text-songket-maroon">
                            @endif
                        </td>
                        <td class="px-3.5 py-3">
                            <p class="font-semibold text-songket-brown">{{ $guest->name }}</p>
                            <div class="flex flex-wrap items-center gap-1.5 mt-1">
                                <span class="rounded-md bg-songket-cream px-2 py-0.5 text-[10px] font-semibold text-songket-maroon">{{ $guest->category }}</span>
                                @if ($guest->address_or_institution)
                                    <span class="text-[11px] text-songket-brown/60">{{ $guest->address_or_institution }}</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-3.5 py-3">
                            @if ($inv)
                                <div class="flex items-center gap-1.5">
                                    <a href="{{ $personalUrl }}" target="_blank" class="font-mono font-semibold text-songket-maroon hover:underline">{{ $inv->unique_code }}</a>
                                    @if (! $inv->is_active)
                                        <span class="rounded bg-red-100 px-1.5 py-0.5 text-[10px] font-semibold text-red-900">Nonaktif</span>
                                    @endif
                                </div>
                                <div class="flex flex-wrap items-center gap-1.5 mt-1.5">
                                    <button type="button" @click="copyText({{ Js::from($personalUrl) }}, 'Link undangan')"
                                            class="rounded border border-songket-brown/20 px-2 py-0.5 text-[11px] font-medium text-songket-brown hover:bg-songket-cream/50 cursor-pointer">
                                        Salin Link
                                    </button>
                                    <button type="button" @click="copyText({{ Js::from($shareText) }}, 'Teks & link undangan')"
                                            class="rounded border border-songket-gold/60 bg-songket-cream/40 px-2 py-0.5 text-[11px] font-semibold text-songket-maroon hover:bg-songket-cream cursor-pointer">
                                        Salin Pesan
                                    </button>
                                    @if ($guest->whatsapp)
                                        <a href="https://wa.me/{{ $guest->whatsapp }}?text={{ rawurlencode($shareText) }}" target="_blank"
                                           class="rounded border border-sriwijaya-emerald/30 px-2 py-0.5 text-[11px] font-medium text-sriwijaya-emerald hover:bg-sriwijaya-emerald/10">
                                            Chat Manual
                                        </a>
                                    @endif
                                </div>
                            @endif
                        </td>
                        <td class="px-3.5 py-3">
                            @if ($inv)
                                <div class="flex flex-col gap-1">
                                    <span class="inline-flex w-fit rounded-full px-2 py-0.5 text-[10px] font-semibold {{ $inv->delivery_status === 'sent' ? 'bg-sriwijaya-emerald/12 text-sriwijaya-emerald' : 'bg-songket-brown/10 text-songket-brown/70' }}">
                                        {{ $inv->delivery_status === 'sent' ? 'Sudah Dikirim' : 'Belum Dikirim' }}
                                    </span>
                                    <span class="text-[11px] text-songket-brown/60">
                                        {{ $inv->opened_at ? 'Dibuka ' . $inv->visit_count . 'x' : 'Belum dibuka' }}
                                    </span>
                                </div>
                            @endif
                        </td>
                        <td class="px-3.5 py-3">
                            @if ($rsvp)
                                @if ($rsvp->status === 'attending')
                                    <span class="rounded-full bg-sriwijaya-emerald/12 px-2.5 py-0.5 text-[11px] font-semibold text-sriwijaya-emerald">Hadir ({{ $rsvp->total_guests }})</span>
                                @elseif ($rsvp->status === 'not_attending')
                                    <span class="rounded-full bg-red-900/10 px-2.5 py-0.5 text-[11px] font-semibold text-red-900">Tidak Hadir</span>
                                @else
                                    <span class="rounded-full bg-amber-500/15 px-2.5 py-0.5 text-[11px] font-semibold text-amber-800">Belum Pasti</span>
                                @endif
                            @else
                                <span class="text-[11px] text-songket-brown/50">Belum konfirmasi</span>
                            @endif
                        </td>
                        <td class="px-3.5 py-3 text-right">
                            <div class="inline-flex flex-wrap justify-end items-center gap-1.5">
                                @if ($inv)
                                    <form method="POST" action="{{ route('admin.invitations.toggle-sent', $inv) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded border border-songket-brown/15 px-2 py-1 text-[11px] hover:bg-songket-cream/40 cursor-pointer">
                                            {{ $inv->delivery_status === 'sent' ? 'Batal Kirim' : 'Tandai Terkirim' }}
                                        </button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.invitations.toggle-active', $inv) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit" class="rounded border border-songket-brown/15 px-2 py-1 text-[11px] hover:bg-songket-cream/40 cursor-pointer">
                                            {{ $inv->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('admin.guests.edit', $guest) }}" class="rounded border border-songket-brown/15 px-2 py-1 text-[11px] hover:bg-songket-cream/40">Ubah</a>
                                <form method="POST" action="{{ route('admin.guests.destroy', $guest) }}" onsubmit="return confirm('Hapus penerima ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded border border-red-900/20 px-2 py-1 text-[11px] text-red-900 hover:bg-red-50 cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-songket-brown/60">
                            Belum ada data penerima untuk filter ini. Tambahkan manual atau import melalui Excel.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>
        {{ $guests->links() }}
    </div>

    @if ($messages->isNotEmpty())
        <div class="border-t border-songket-brown/10 pt-5 flex flex-col gap-3">
            <h4 class="font-display text-base text-songket-brown">Ucapan & Buku Tamu ({{ $messages->count() }} Terbaru)</h4>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-3">
                @foreach ($messages as $msg)
                    <div class="rounded-xl border border-songket-brown/10 bg-white p-3.5 flex items-start justify-between gap-3">
                        <div>
                            <div class="flex items-center gap-2">
                                <p class="text-xs font-semibold text-songket-brown">{{ $msg->sender_name }}</p>
                                @if (! $msg->is_visible)
                                    <span class="rounded bg-songket-brown/10 px-1.5 py-0.5 text-[10px] text-songket-brown/70">Disembunyikan</span>
                                @endif
                            </div>
                            <p class="text-xs text-songket-brown/75 mt-1">{{ $msg->message }}</p>
                        </div>
                        @if (Route::has('admin.messages.toggle'))
                            <div class="flex items-center gap-1 shrink-0">
                                <form method="POST" action="{{ route('admin.messages.toggle', $msg) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="rounded border border-songket-brown/15 px-2 py-1 text-[10px] cursor-pointer">
                                        {{ $msg->is_visible ? 'Sembunyikan' : 'Tampilkan' }}
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.messages.destroy', $msg) }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="rounded border border-red-900/20 px-2 py-1 text-[10px] text-red-900 cursor-pointer">Hapus</button>
                                </form>
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <div x-show="showAddModal" x-cloak class="fixed inset-0 z-50 bg-songket-brown/50 flex items-center justify-center p-4">
        <div @click.outside="showAddModal = false" class="w-full max-w-lg rounded-2xl bg-songket-ivory border border-songket-brown/15 p-6 flex flex-col gap-4">
            <div class="flex items-center justify-between border-b border-songket-brown/10 pb-3">
                <h3 class="font-display text-lg text-songket-brown">Tambah Penerima Undangan</h3>
                <button type="button" @click="showAddModal = false" class="text-sm text-songket-brown/60 cursor-pointer">&times;</button>
            </div>
            <form method="POST" action="{{ route('admin.guests.store') }}" class="flex flex-col gap-3.5">
                @csrf
                <input type="hidden" name="event_id" value="{{ $event->id }}">
                <div class="flex flex-col gap-1">
                    <label class="text-xs font-semibold text-songket-brown/80">Nama Lengkap Penerima</label>
                    <input type="text" name="name" required placeholder="Contoh: Kms. H. Arif Budiman & Keluarga" class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2 text-sm">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div class="flex flex-col gap-1">
                        <label class="text-xs font-semibold text-songket-brown/80">Kategori Tamu</label>
                        <input type="text" name="category" list="guest-categories" value="VIP" class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2 text-sm">
                        <datalist id="guest-categories">
                            @foreach (\App\Models\Guest::DEFAULT_CATEGORIES as $cat)
                                <option value="{{ $cat }}"></option>
                            @endforeach
                        </datalist>
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-xs font-semibold text-songket-brown/80">Nomor WhatsApp (Opsional)</label>
                        <input type="text" name="whatsapp" placeholder="08127100XXXX" class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2 text-sm">
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-3">
                    <div class="col-span-2 flex flex-col gap-1">
                        <label class="text-xs font-semibold text-songket-brown/80">Alamat / Instansi (Opsional)</label>
                        <input type="text" name="address_or_institution" placeholder="Palembang / Instansi" class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2 text-sm">
                    </div>
                    <div class="flex flex-col gap-1">
                        <label class="text-xs font-semibold text-songket-brown/80">Kuota Tamu</label>
                        <input type="number" name="allocated_pax" value="2" min="1" max="20" class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2 text-sm">
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="showAddModal = false" class="rounded-xl border border-songket-brown/20 bg-white px-4 py-2 text-xs font-semibold">Batal</button>
                    <button type="submit" class="rounded-xl bg-songket-maroon px-5 py-2 text-xs font-semibold text-songket-ivory cursor-pointer">Simpan & Buat Kode Unik</button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="showImportModal" x-cloak class="fixed inset-0 z-50 bg-songket-brown/50 flex items-center justify-center p-4">
        <div @click.outside="showImportModal = false" class="w-full max-w-md rounded-2xl bg-songket-ivory border border-songket-brown/15 p-6 flex flex-col gap-4">
            <div class="flex items-center justify-between border-b border-songket-brown/10 pb-3">
                <h3 class="font-display text-lg text-songket-brown">Import Penerima via Excel</h3>
                <button type="button" @click="showImportModal = false" class="text-sm text-songket-brown/60 cursor-pointer">&times;</button>
            </div>
            <p class="text-xs text-songket-brown/75 leading-relaxed">
                Unggah file <strong>.xlsx</strong> atau <strong>.csv</strong> dengan urutan kolom: <em>Nama Penerima, Nomor WhatsApp, Kategori, Alamat/Instansi, Kuota Tamu</em>. Setiap penerima otomatis mendapatkan kode undangan unik.
            </p>
            <a href="{{ route('admin.guests.template-excel') }}" class="text-xs font-semibold text-songket-maroon hover:underline">
                Unduh Contoh File Template Excel (.xlsx)
            </a>
            <form method="POST" action="{{ route('admin.events.guests.import', $event) }}" enctype="multipart/form-data" class="flex flex-col gap-4">
                @csrf
                <input type="file" name="file" required accept=".xlsx,.xls,.csv" class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2 text-xs">
                <div class="flex justify-end gap-2">
                    <button type="button" @click="showImportModal = false" class="rounded-xl border border-songket-brown/20 bg-white px-4 py-2 text-xs font-semibold">Batal</button>
                    <button type="submit" class="rounded-xl bg-songket-maroon px-5 py-2 text-xs font-semibold text-songket-ivory cursor-pointer">Proses Import</button>
                </div>
            </form>
        </div>
    </div>
</div>
