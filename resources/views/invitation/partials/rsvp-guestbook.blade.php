@props([
    'guest',
    'invitation',
    'panelClass' => 'bg-white/95 border border-songket-gold/40 text-songket-brown',
    'buttonClass' => 'bg-songket-maroon text-songket-ivory hover:bg-songket-maroon-dark',
])

<div id="rsvp-section" class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <div class="lg:col-span-6 rounded-3xl p-6 sm:p-8 flex flex-col gap-5 {{ $panelClass }}">
        <div class="flex flex-col gap-1">
            <span class="text-[11px] font-semibold uppercase tracking-[0.2em] text-songket-gold">Konfirmasi Kehadiran</span>
            <h3 class="font-serif text-2xl sm:text-3xl font-semibold">Formulir RSVP</h3>
            <p class="text-xs opacity-75">Mohon konfirmasi kehadiran Bapak/Ibu/Saudara/i untuk membantu persiapan penyambutan kami.</p>
        </div>

        <template x-if="rsvpSavedStatus">
            <div class="rounded-xl border border-sriwijaya-emerald/30 bg-sriwijaya-emerald/10 px-4 py-2.5 text-xs text-sriwijaya-emerald font-medium">
                Status konfirmasi Anda tercatat. Anda tetap dapat memperbarui pilihan di bawah bila diperlukan.
            </div>
        </template>

        <form @submit.prevent="submitRsvp()" class="flex flex-col gap-4">
            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold uppercase tracking-wider opacity-80">Nama Penerima</label>
                <input type="text" x-model="rsvpForm.guest_name" required
                       class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2.5 text-sm text-songket-brown focus:border-songket-maroon focus:outline-none">
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold uppercase tracking-wider opacity-80">Status Kehadiran</label>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                    <label class="rounded-xl border px-3 py-2.5 text-xs font-semibold text-center cursor-pointer transition"
                           :class="rsvpForm.status === 'attending' ? 'border-songket-maroon bg-songket-maroon text-songket-ivory' : 'border-songket-brown/20 bg-white text-songket-brown'">
                        <input type="radio" value="attending" x-model="rsvpForm.status" class="sr-only">
                        <span>Hadir</span>
                    </label>
                    <label class="rounded-xl border px-3 py-2.5 text-xs font-semibold text-center cursor-pointer transition"
                           :class="rsvpForm.status === 'not_attending' ? 'border-songket-maroon bg-songket-maroon text-songket-ivory' : 'border-songket-brown/20 bg-white text-songket-brown'">
                        <input type="radio" value="not_attending" x-model="rsvpForm.status" class="sr-only">
                        <span>Tidak Hadir</span>
                    </label>
                    <label class="rounded-xl border px-3 py-2.5 text-xs font-semibold text-center cursor-pointer transition"
                           :class="rsvpForm.status === 'uncertain' ? 'border-songket-maroon bg-songket-maroon text-songket-ivory' : 'border-songket-brown/20 bg-white text-songket-brown'">
                        <input type="radio" value="uncertain" x-model="rsvpForm.status" class="sr-only">
                        <span>Belum Bisa Memastikan</span>
                    </label>
                </div>
            </div>

            <div x-show="rsvpForm.status === 'attending'" x-cloak class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold uppercase tracking-wider opacity-80">Jumlah Tamu yang Akan Hadir</label>
                <input type="number" min="1" max="10" x-model.number="rsvpForm.total_guests"
                       class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2.5 text-sm text-songket-brown focus:border-songket-maroon focus:outline-none">
            </div>

            <div class="flex flex-col gap-1.5">
                <label class="text-xs font-semibold uppercase tracking-wider opacity-80">Pesan atau Ucapan (Opsional)</label>
                <textarea rows="3" x-model="rsvpForm.message" placeholder="Tuliskan doa restu atau pesan singkat..."
                          class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2.5 text-sm text-songket-brown focus:border-songket-maroon focus:outline-none"></textarea>
            </div>

            <button type="submit" :disabled="submittingRsvp"
                    class="rounded-xl px-5 py-3 text-xs font-semibold tracking-wider uppercase transition cursor-pointer disabled:opacity-50 {{ $buttonClass }}">
                <span x-text="submittingRsvp ? 'Menyimpan...' : 'Kirim Konfirmasi RSVP'"></span>
            </button>
        </form>
    </div>

    <div class="lg:col-span-6 rounded-3xl p-6 sm:p-8 flex flex-col gap-5 {{ $panelClass }}">
        <div class="flex flex-col gap-1">
            <span class="text-[11px] font-semibold uppercase tracking-[0.2em] text-songket-gold">Buku Tamu Digital</span>
            <h3 class="font-serif text-2xl sm:text-3xl font-semibold">Ucapan & Doa Restu</h3>
            <p class="text-xs opacity-75">Sampaikan salam hangat dan harapan terbaik bagi penyelenggara acara.</p>
        </div>

        <form @submit.prevent="submitWish()" class="flex flex-col gap-3 border-b border-songket-gold/25 pb-5">
            <input type="text" x-model="wishForm.sender_name" required placeholder="Nama Anda"
                   class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2 text-sm text-songket-brown">
            <textarea rows="2" x-model="wishForm.message" required placeholder="Tulis ucapan untuk buku tamu..."
                      class="rounded-xl border border-songket-brown/20 bg-white px-3.5 py-2 text-sm text-songket-brown"></textarea>
            <button type="submit" :disabled="submittingWish"
                    class="self-end rounded-xl border border-songket-gold/60 bg-songket-cream/60 px-4 py-2 text-xs font-semibold text-songket-maroon hover:bg-songket-cream cursor-pointer">
                <span x-text="submittingWish ? 'Mengirim...' : 'Kirim Ucapan'"></span>
            </button>
        </form>

        <div class="flex flex-col gap-3 max-h-80 overflow-y-auto pr-1">
            <template x-if="messages.length === 0">
                <p class="text-xs opacity-65 text-center py-6">Jadilah yang pertama menuliskan ucapan pada buku tamu.</p>
            </template>
            <template x-for="item in messages" :key="item.id">
                <div class="rounded-2xl border border-songket-gold/25 bg-songket-ivory/80 p-3.5 flex flex-col gap-1">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-songket-maroon" x-text="item.sender_name"></span>
                        <span class="text-[10px] opacity-55" x-text="item.time"></span>
                    </div>
                    <p class="text-xs leading-relaxed text-songket-brown/85" x-text="item.message"></p>
                </div>
            </template>
        </div>
    </div>
</div>
