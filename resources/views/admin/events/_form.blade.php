@php
    $isEdit = isset($event);
    $initialRundown = old('rundown', $isEdit && is_array($event->rundown) && count($event->rundown) ? $event->rundown : [
        ['time' => '09:00 - 10:30 WIB', 'title' => 'Pembukaan & Prosesi Utama', 'description' => 'Penyambutan tamu kehormatan'],
    ]);
    $initialAdat = (bool) old('enable_palembang_adat', $isEdit ? $event->enable_palembang_adat : true);
@endphp

<div class="flex flex-col gap-6"
     x-data="{
        rundown: {{ Js::from(array_values($initialRundown)) }},
        adatEnabled: {{ $initialAdat ? 'true' : 'false' }},
        addRundown() {
            this.rundown.push({ time: '', title: '', description: '' });
        },
        removeRundown(idx) {
            if (this.rundown.length > 1) this.rundown.splice(idx, 1);
        },
        fillPalembangPreset() {
            this.$refs.palembangGreeting.value = 'Tabik pun, salam takzim serta hormat kami dari Bumi Sriwijaya, Palembang Darussalam.';
            this.$refs.palembangPantun.value = 'Tenun songket benang keemasan,\nDipakai anggun di tepian Musi.\nKehadiran Bapak/Ibu kami nantikan,\nMenjadi doa restu yang paling berarti.';
        }
     }">

    <div class="rounded-2xl bg-songket-ivory border border-songket-brown/10 p-6 flex flex-col gap-5">
        <div class="border-b border-songket-brown/10 pb-3">
            <h2 class="font-display text-lg text-songket-brown">1. Informasi Utama Acara</h2>
            <p class="text-xs text-songket-brown/60">Tentukan kategori acara, judul undangan, dan identitas penyelenggara.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Kategori Acara</label>
                <select name="event_type" required class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2.5 text-sm">
                    @foreach ($eventTypes as $key => $label)
                        <option value="{{ $key }}" @selected(old('event_type', $event->event_type ?? 'wedding') === $key)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Judul Undangan</label>
                <input type="text" name="invitation_title" required
                       value="{{ old('invitation_title', $event->invitation_title ?? 'Undangan Kehormatan') }}"
                       placeholder="Contoh: Walimatul Ursy / Undangan Resmi"
                       class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2.5 text-sm">
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Nama Acara</label>
                <input type="text" name="event_name" required
                       value="{{ old('event_name', $event->event_name ?? '') }}"
                       placeholder="Contoh: Resepsi Pernikahan Raden & Nyimas"
                       class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2.5 text-sm">
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Nama Penyelenggara</label>
                <input type="text" name="organizer_name" required
                       value="{{ old('organizer_name', $event->organizer_name ?? '') }}"
                       placeholder="Contoh: Keluarga Besar Kemas H. Mahmud"
                       class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2.5 text-sm">
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Tanggal & Waktu Mulai</label>
                <input type="datetime-local" name="event_date" required
                       value="{{ old('event_date', isset($event) ? $event->event_date->format('Y-m-d\TH:i') : '') }}"
                       class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2.5 text-sm">
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Tanggal & Waktu Selesai (Opsional)</label>
                <input type="datetime-local" name="event_end_date"
                       value="{{ old('event_end_date', isset($event) && $event->event_end_date ? $event->event_end_date->format('Y-m-d\TH:i') : '') }}"
                       class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Deskripsi Acara</label>
            <textarea name="description" rows="3" placeholder="Tuliskan rangkaian pengantar atau maksud penyelenggaraan acara..."
                      class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2.5 text-sm">{{ old('description', $event->description ?? '') }}</textarea>
        </div>
    </div>

    <div class="rounded-2xl bg-songket-ivory border border-songket-brown/10 p-6 flex flex-col gap-5">
        <div class="border-b border-songket-brown/10 pb-3">
            <h2 class="font-display text-lg text-songket-brown">2. Pilihan Tema Desain Khas Palembang</h2>
            <p class="text-xs text-songket-brown/60">Setiap template memiliki komposisi layout, tipografi, dan ornamen budaya Palembang yang berbeda nyata.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-3.5">
            @foreach ($templates as $tpl)
                <label class="relative rounded-xl border border-songket-brown/15 bg-white p-4 flex flex-col gap-2.5 cursor-pointer hover:border-songket-gold transition">
                    <div class="flex items-center justify-between gap-2">
                        <div class="flex items-center gap-2">
                            <input type="radio" name="invitation_template_id" value="{{ $tpl->id }}"
                                   @checked((int) old('invitation_template_id', $event->invitation_template_id ?? $templates->first()?->id) === $tpl->id)
                                   class="text-songket-maroon focus:ring-songket-maroon">
                            <span class="font-semibold text-sm text-songket-brown">{{ $tpl->name }}</span>
                        </div>
                        <div class="flex items-center gap-1">
                            <span class="w-3.5 h-3.5 rounded-full border border-black/10" style="background-color: {{ $tpl->primary_color }}"></span>
                            <span class="w-3.5 h-3.5 rounded-full border border-black/10" style="background-color: {{ $tpl->secondary_color }}"></span>
                            <span class="w-3.5 h-3.5 rounded-full border border-black/10" style="background-color: {{ $tpl->bg_color }}"></span>
                        </div>
                    </div>
                    <p class="text-[11px] font-medium text-songket-maroon">{{ $tpl->recommended_for }}</p>
                    <p class="text-xs text-songket-brown/70 leading-relaxed">{{ $tpl->description }}</p>
                </label>
            @endforeach
        </div>
    </div>

    <div class="rounded-2xl bg-songket-ivory border border-songket-brown/10 p-6 flex flex-col gap-5">
        <div class="border-b border-songket-brown/10 pb-3">
            <h2 class="font-display text-lg text-songket-brown">3. Lokasi, Peta, Dress Code & Kontak</h2>
            <p class="text-xs text-songket-brown/60">Detail gedung/tempat di Palembang atau kota penyelenggaraan beserta tautan navigasi Google Maps.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Nama Tempat / Gedung</label>
                <input type="text" name="location_name" required
                       value="{{ old('location_name', $event->location_name ?? '') }}"
                       placeholder="Contoh: Griya Agung / Hotel Aryaduta Palembang"
                       class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2.5 text-sm">
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Tautan Google Maps (URL)</label>
                <input type="url" name="google_maps_url"
                       value="{{ old('google_maps_url', $event->google_maps_url ?? '') }}"
                       placeholder="https://maps.google.com/?q=..."
                       class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2.5 text-sm">
            </div>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Alamat Lengkap Lokasi</label>
            <textarea name="location_address" rows="2" required placeholder="Jl. Demang Lebar Daun No. 9, Ilir Barat I, Kota Palembang, Sumatera Selatan"
                      class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2.5 text-sm">{{ old('location_address', $event->location_address ?? '') }}</textarea>
        </div>

        <div class="flex flex-col gap-1.5">
            <label class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Google Maps Embed (Iframe atau URL HTTPS Embed — Opsional)</label>
            <input type="text" name="google_maps_embed"
                   value="{{ old('google_maps_embed', $event->google_maps_embed ?? '') }}"
                   placeholder="Tempel kode <iframe src='https://www.google.com/maps/embed...'> dari Google Maps"
                   class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2.5 text-sm">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Dress Code (Opsional)</label>
                <input type="text" name="dress_code"
                       value="{{ old('dress_code', $event->dress_code ?? '') }}"
                       placeholder="Batik / Tenun Songket / Formal"
                       class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2.5 text-sm">
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Nama Kontak Penyelenggara</label>
                <input type="text" name="contact_name"
                       value="{{ old('contact_name', $event->contact_name ?? '') }}"
                       placeholder="Panitia / Keluarga"
                       class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2.5 text-sm">
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Nomor WhatsApp Kontak</label>
                <input type="text" name="contact_phone"
                       value="{{ old('contact_phone', $event->contact_phone ?? '') }}"
                       placeholder="08127100XXXX"
                       class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2.5 text-sm">
            </div>
        </div>
    </div>

    <div class="rounded-2xl bg-songket-ivory border border-songket-brown/10 p-6 flex flex-col gap-4">
        <div class="flex items-center justify-between border-b border-songket-brown/10 pb-3">
            <div>
                <h2 class="font-display text-lg text-songket-brown">4. Susunan Acara (Rundown)</h2>
                <p class="text-xs text-songket-brown/60">Tambahkan tahapan waktu pelaksanaan acara.</p>
            </div>
            <button type="button" @click="addRundown()" class="rounded-lg border border-songket-maroon/30 bg-white px-3 py-1.5 text-xs font-semibold text-songket-maroon hover:bg-songket-cream/40 cursor-pointer">
                + Tambah Sesi
            </button>
        </div>

        <template x-for="(item, index) in rundown" :key="index">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-start rounded-xl bg-white p-3.5 border border-songket-brown/10">
                <div class="md:col-span-3">
                    <input type="text" :name="`rundown[${index}][time]`" x-model="item.time" placeholder="09:00 - 10:00 WIB"
                           class="w-full rounded-lg border border-songket-brown/20 px-3 py-2 text-xs">
                </div>
                <div class="md:col-span-4">
                    <input type="text" :name="`rundown[${index}][title]`" x-model="item.title" placeholder="Nama Sesi Acara"
                           class="w-full rounded-lg border border-songket-brown/20 px-3 py-2 text-xs">
                </div>
                <div class="md:col-span-4">
                    <input type="text" :name="`rundown[${index}][description]`" x-model="item.description" placeholder="Keterangan singkat"
                           class="w-full rounded-lg border border-songket-brown/20 px-3 py-2 text-xs">
                </div>
                <div class="md:col-span-1 flex justify-end">
                    <button type="button" @click="removeRundown(index)" class="rounded-lg px-2.5 py-2 text-xs text-red-800 hover:bg-red-50 cursor-pointer">Hapus</button>
                </div>
            </div>
        </template>
    </div>

    <div class="rounded-2xl bg-songket-ivory border border-songket-brown/10 p-6 flex flex-col gap-5">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-songket-brown/10 pb-3">
            <div>
                <h2 class="font-display text-lg text-songket-brown">5. Salam, Adat & Pantun Palembang</h2>
                <p class="text-xs text-songket-brown/60">Atur salam Bahasa Indonesia serta opsi ungkapan adat dan pantun khas Palembang.</p>
            </div>
            <button type="button" @click="adatEnabled = true; $nextTick(() => fillPalembangPreset())" class="rounded-lg border border-songket-gold/60 bg-songket-cream/60 px-3 py-1.5 text-xs font-semibold text-songket-maroon cursor-pointer">
                Isi Contoh Adat & Pantun Palembang
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Salam Pembuka (Bahasa Indonesia)</label>
                <textarea name="opening_greeting" rows="2" class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2.5 text-sm">{{ old('opening_greeting', $event->opening_greeting ?? 'Assalamualaikum Warahmatullahi Wabarakatuh. Dengan memohon rahmat dan ridho Tuhan Yang Maha Esa, kami mengundang Bapak/Ibu/Saudara/i untuk menghadiri acara kami.') }}</textarea>
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Salam Penutup Undangan</label>
                <textarea name="closing_greeting" rows="2" class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2.5 text-sm">{{ old('closing_greeting', $event->closing_greeting ?? 'Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Bapak/Ibu/Saudara/i berkenan hadir dan memberikan doa restu.') }}</textarea>
            </div>
        </div>

        <label class="inline-flex items-center gap-2.5 cursor-pointer">
            <input type="hidden" name="enable_palembang_adat" value="0">
            <input type="checkbox" name="enable_palembang_adat" value="1" x-model="adatEnabled" class="rounded border-songket-brown/30 text-songket-maroon focus:ring-songket-maroon">
            <span class="text-sm font-medium text-songket-brown">Tampilkan Ungkapan Adat & Kutipan Pantun Khas Palembang</span>
        </label>

        <div x-show="adatEnabled" x-cloak class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Salam / Ungkapan Adat Palembang</label>
                <textarea x-ref="palembangGreeting" name="palembang_greeting" rows="3" placeholder="Tabik pun, salam takzim dari Bumi Sriwijaya..."
                          class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2.5 text-sm">{{ old('palembang_greeting', $event->palembang_greeting ?? '') }}</textarea>
            </div>
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Kutipan Pantun Palembang</label>
                <textarea x-ref="palembangPantun" name="palembang_pantun" rows="3" placeholder="Kain songket benang keemasan..."
                          class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2.5 text-sm">{{ old('palembang_pantun', $event->palembang_pantun ?? '') }}</textarea>
            </div>
        </div>
    </div>

    <div class="rounded-2xl bg-songket-ivory border border-songket-brown/10 p-6 flex flex-col gap-5">
        <div class="border-b border-songket-brown/10 pb-3">
            <h2 class="font-display text-lg text-songket-brown">6. Visual Cover, Galeri & Publikasi</h2>
            <p class="text-xs text-songket-brown/60">Unggah foto utama acara dan foto galeri pendukung (JPG, PNG, WEBP maks. 4 MB).</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div class="flex flex-col gap-2">
                <label class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Foto Cover Utama</label>
                <input type="file" name="main_image" accept="image/*" class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2 text-xs">
                @if ($isEdit && $event->main_image)
                    <p class="text-xs text-sriwijaya-emerald">Cover saat ini tersimpan ({{ basename($event->main_image) }}). Unggah baru untuk mengganti.</p>
                @endif
            </div>

            <div class="flex flex-col gap-2">
                <label class="text-xs font-semibold uppercase tracking-wider text-songket-brown/80">Tambah Foto Galeri (Bisa Pilih Beberapa)</label>
                <input type="file" name="galleries[]" multiple accept="image/*" class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2 text-xs">
            </div>
        </div>

        <label class="inline-flex items-center gap-2.5 cursor-pointer pt-1">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $event->is_active ?? true)) class="rounded border-songket-brown/30 text-songket-maroon focus:ring-songket-maroon">
            <span class="text-sm font-semibold text-songket-brown">Publikasikan Acara (tautan undangan penerima aktif & dapat diakses)</span>
        </label>
    </div>

    <div class="flex items-center justify-end gap-3">
        <a href="{{ route('admin.events.index') }}" class="rounded-xl border border-songket-brown/20 bg-white px-5 py-2.5 text-xs font-semibold text-songket-brown">Batal</a>
        <button type="submit" class="rounded-xl bg-songket-maroon px-6 py-2.5 text-xs font-semibold text-songket-ivory hover:bg-songket-maroon-dark cursor-pointer">
            {{ $isEdit ? 'Simpan Perubahan Acara' : 'Simpan & Buat Acara' }}
        </button>
    </div>
</div>
