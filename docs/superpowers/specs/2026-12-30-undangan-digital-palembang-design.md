# Spesifikasi Desain: Aplikasi Undangan Digital Budaya Palembang (Sriwijaya Invite)

**Tanggal:** 2026-12-30  
**Stack Utama:** Laravel 12, PHP 8.4, MySQL 8.4, Blade, Tailwind CSS v4, Alpine.js, SweetAlert2, PhpSpreadsheet, DomPDF

---

## 1. Tujuan & Latar Belakang (Intent & Why)

Membangun aplikasi web **Undangan Digital Berbasis Website** yang utuh dan siap pakai untuk mengelola berbagai jenis acara (pernikahan, ulang tahun, acara resmi instansi, seminar, wisuda, syukuran, acara keluarga) dengan identitas visual khas **Kota Palembang – Sumatera Selatan** yang modern, anggun, minimalis, dan eksklusif.

Aplikasi melayani dua peran utama:
1. **Admin**: Mengelola acara, memilih & melakukan preview template undangan Palembang, mengelola daftar penerima (termasuk import Excel), menghasilkan kode & link undangan unik personal untuk dikirim manual oleh Admin, memantau kunjungan serta konfirmasi RSVP/ucapan, dan mengunduh laporan dalam format Excel serta PDF.
2. **Penerima Undangan**: Membuka link personal (`/invitation/{kode}`) tanpa login melalui smartphone maupun desktop, menikmati animasi pembukaan cover/amplop undangan yang halus, membaca rincian acara & elemen budaya Palembang, melihat lokasi Maps & menyimpan jadwal ke kalender, serta mengirim konfirmasi kehadiran (RSVP) dan ucapan buku tamu.

---

## 2. Sasaran, Non-Sasaran & Anti-Sasaran

### Sasaran (Goals)
- Aplikasi Laravel 12 terintegrasi penuh dengan database MySQL nyata, autentikasi Admin aman, dan middleware role-based access control (`admin`).
- Dashboard Admin bergaya aplikasi SaaS modern yang bersih, intuitif bagi pengguna awam, dan menampilkan metrik real-time (total undangan, terkirim, dibuka, RSVP, statistik kehadiran, acara aktif).
- Lima (5) template undangan Palembang yang memiliki **struktur tata letak (layout), komposisi visual, tipografi, dan ornamen vektor SVG yang benar-benar berbeda** (bukan sekadar pergantian warna CSS).
- Sistem link personal berkode unik non-sekuensial (tidak mengekspos ID database) yang mencatat waktu dibuka, jumlah kunjungan, status aktif/nonaktif link, serta waktu & isi RSVP.
- Fitur Import penerima dari Excel (`.xlsx`/`.csv`) serta Export daftar tamu & laporan kehadiran ke Excel (`.xlsx`) dan PDF (`DomPDF`).

### Non-Sasaran (Non-Goals)
- **Tanpa integrasi API WhatsApp pihak ketiga**: Distribusi undangan dilakukan secara manual oleh Admin menggunakan kode/link unik (disediakan fitur *Salin Link*, *Salin Teks Undangan Personal*, pintasan opsional buka `wa.me` di tab baru, dan tombol penanda manual status *Sudah Dikirim*).
- Tanpa registrasi mandiri (self-registration) untuk publik atau tamu; akun Admin dikelola secara internal.
- Tanpa sistem pembayaran/langganan multi-tenant atau editor drag-and-drop kanvas bebas.

### Anti-Sasaran (Anti-Goals — Kondisi Gagal Visual/UX)
- Tampilan dashboard atau undangan yang terlihat seperti hasil generator AI generik (gradien neon, bayangan tebal berlebihan, tata letak kartu kaku yang monoton, atau penggunaan ikon emoji).
- Motif Songket atau ukiran tradisional yang terlalu padat hingga mengganggu keterbacaan informasi utama acara.
- Warna emas kuning terang yang mencolok (harus memakai aksen emas metalik lembut `#C5A04F`) atau ilustrasi clipart murahan.
- Animasi berlebihan yang memberatkan browser smartphone kelas menengah ke bawah.

---

## 3. Batasan Teknis (Constraints)

- **Backend:** PHP 8.4 (`C:\laragon\bin\php\php-8.4.12-nts-Win32-vs17-x64\php.exe`), Laravel 12.
- **Database:** MySQL 8.4 (`C:\laragon\bin\mysql\mysql-8.4.3-winx64`, database `undangandigital`), seluruh relasi menggunakan foreign key di migration Laravel.
- **Frontend:** Blade Templates, Tailwind CSS v4 (konfigurasi CSS-first via `@import "tailwindcss"` dan `@theme`), Alpine.js untuk interaksi UI ringan, Vanilla JS `fetch` + SweetAlert2 untuk notifikasi & pengiriman AJAX RSVP/ucapan.
- **Dokumen & Laporan:** `phpoffice/phpspreadsheet` untuk baca/tulis `.xlsx` dan `.csv`; `barryvdh/laravel-dompdf` untuk cetak laporan PDF.
- **Keamanan:** Proteksi CSRF aktif di semua request tulis, validasi menggunakan `FormRequest`, password di-hash (`bcrypt`), middleware `EnsureUserIsAdmin`, rate-limiting publik pada endpoint RSVP dan Buku Tamu (`throttle:15,1`), serta sanitasi output Blade (`{{ }}`).

---

## 4. Pendekatan Arsitektur yang Dipilih

### Opsi yang Dipertimbangkan
1. **Pendekatan 1 — Blade Modular + Tailwind CSS v4 + Alpine.js/Fetch + PhpSpreadsheet & DomPDF *(Dipilih User)***: Memisahkan dashboard Admin dan 5 template undangan ke komponen/layout Blade mandiri dengan aset Vite Tailwind v4 yang sangat ringan di perangkat mobile tamu, serta interaksi AJAX terfokus untuk RSVP dan buku tamu.
2. **Pendekatan 2 — Laravel 12 + Livewire 3 Full-Stack**: Memudahkan tabel interaktif di Admin, tetapi menambah payload script dan kerumitan *DOM morphing* terhadap animasi amplop halaman undangan publik.
3. **Pendekatan 3 — Mesin Template JSON Schema Builder**: Fleksibel untuk menyusun ulang blok dari database, namun terlalu kompleks dan membuat kelima template Palembang tampak seragam.

**Alasan Pemilihan:** Pendekatan 1 memberikan performa muat halaman tercepat di smartphone penerima, kebebasan penuh membedakan desain 5 template Palembang hingga level markup HTML/SVG, dan kompatibilitas paling stabil di PHP 8.4.

---

## 5. Spesifikasi Fitur & Keputusan User vs Keputusan Builder

### A. Identitas Visual & Palet Warna Palembang (ditetapkan User)

| Nama Token | Kode HEX | Peran Visual |
|---|---|---|
| `songket-maroon` | `#641E2B` | Warna utama, header seremonial, tombol primer |
| `songket-gold` | `#C5A04F` | Ornamen Songket, garis aksen, badge & highlight metalik halus |
| `songket-cream` | `#F5EBD8` | Latar belakang hangat bernuansa budaya |
| `songket-brown` | `#382820` | Teks utama kontras tinggi |
| `songket-ivory` | `#FFFDF7` | Latar belakang bersih / kartu konten & dashboard |
| `sriwijaya-emerald` | `#174D3D` | Aksen sekunder & warna dominan tema Sriwijaya Classic |

- **Tipografi *(Keputusan Builder)*:**
  - Serif Tajuk Undangan: `Cormorant Garamond` & `Playfair Display` (elegan, editorial, berkelas).
  - Sans-Serif UI & Isi: `Plus Jakarta Sans` (modern, sangat terbaca di layar kecil maupun tabel SaaS Admin).
- **Elemen Vektor Budaya *(Keputusan Builder)*:** Seluruh elemen dekoratif dibuat sebagai komponen Blade SVG vektor garis halus (*custom line-art & geometric pattern*) tanpa gambar clipart:
  1. `x-ornament.songket-pattern` & `x-ornament.songket-corner` (pola geometris bintang/lepus Songket Palembang dengan opasitas rendah 4%–12%).
  2. `x-ornament.rumah-limas` (siluet arsitektur atap bertingkat Rumah Limas dengan tanduk simbar).
  3. `x-ornament.ampera-bridge` (siluet menara kembar & kabel Jembatan Ampera).
  4. `x-ornament.palembang-carving` & `x-ornament.melati-divider` (pembatas seksi ukiran lakuer Palembang dipadu kuncup melati/mawar).

### B. Lima (5) Template Undangan Berbeda Nyata

Setiap template berada di `resources/views/invitation/templates/{slug}.blade.php` dengan arsitektur visual tersendiri:

1. **Palembang Royal Songket (`palembang-royal-songket`)**
   - *Cover Pembuka:* Latar Maroon `#641E2B` pekat dengan bingkai emas ganda berukir sudut Songket, siluet Rumah Limas emas di tengah, animasi belah tirai vertikal (*royal curtain reveal*) saat tombol "Buka Undangan" ditekan.
   - *Isi:* Layout seremonial simetris vertikal, panel krem berbingkai emas tipis, penonjolan salam adat & pantun Palembang di dalam kartu medali, timeline susunan acara berbentuk pilar tengah.
2. **Palembang Modern Heritage (`palembang-modern-heritage`)**
   - *Cover Pembuka:* Latar Cream `#F5EBD8` bergaya majalah editorial asimetris (foto/tipografi besar di sisi kiri/atas, kartu nama penerima di sisi kanan/bawah), animasi *smooth slide-up veil*.
   - *Isi:* Grid split 2-kolom pada layar lebar dan kartu bertumpuk bersih di mobile, angka tanggal berukuran besar, aksen Maroon & Gold minimalis pada garis tepi kiri.
3. **Sriwijaya Classic (`sriwijaya-classic`)**
   - *Cover Pembuka:* Dominasi Emerald `#174D3D`, Gold `#C5A04F`, dan Cream `#F5EBD8` dengan kubah lengkung klasik (*Sriwijaya heritage arch*) dan motif bunga melati-teratai, animasi *archway scale & fade*.
   - *Isi:* Kartu konten melengkung di bagian atas (*arch framing*), tipografi klasik agung, blok hitung mundur berbentuk lencana emas-zamrud, pemisah seksi ukiran klasik.
4. **Ampera Elegant (`ampera-elegant`)**
   - *Cover Pembuka:* Nuansa Warm Cream `#F5EBD8` & Maroon `#641E2B` dengan ilustrasi lanskap garis Jembatan Ampera & pantulan Sungai Musi di bagian kaki cover, animasi *envelope flap & lift*.
   - *Isi:* Tata letak terstruktur rapi untuk acara formal, instansi, wisuda, maupun keluarga; header hero berilustrasi Ampera, kartu agenda berformat jadwal waktu tegas, serta blok lokasi & dress code yang menonjol.
5. **Songket Minimalist (`songket-minimalist`)**
   - *Cover Pembuka:* Latar Ivory `#FFFDF7` ekstra bersih dengan teks Dark Brown `#382820`, ruang kosong (*whitespace*) luas, dan satu pita tipis motif geometris Songket emas, animasi *gentle fade & upward drift*.
   - *Isi:* Fokus penuh pada keindahan tipografi serif-sans dan kejelasan informasi acara, garis pembatas 1px halus, galeri grid bersih, dan form RSVP minimalis.

### C. Skema Database & Relasi (9 Tabel Migration Laravel)

Memenuhi dan melengkapi 8 tabel minimal yang diminta agar seluruh fitur (termasuk galeri multi-foto) berjalan murni relasional:

1. **`users`**
   - `id`, `name`, `email` (unique), `password`, `role` (`string`, default `'admin'`, terindeks), `remember_token`, `timestamps`.
2. **`invitation_templates`**
   - `id`, `name`, `slug` (unique), `view_name`, `recommended_for`, `primary_color`, `secondary_color`, `bg_color`, `description`, `is_active` (boolean default `true`), `timestamps`.
3. **`events`**
   - `id`, `user_id` (FK `users.id` cascade), `invitation_template_id` (FK `invitation_templates.id` restrict), `event_type` (`wedding`, `birthday`, `official`, `seminar`, `graduation`, `thanksgiving`, `family`), `event_name`, `organizer_name`, `invitation_title`, `slug` (unique), `event_date` (datetime), `event_end_date` (datetime nullable), `location_name`, `location_address` (text), `google_maps_url` (string 1000 nullable), `google_maps_embed` (text nullable — URL `iframe src` atau koordinat), `description` (text nullable), `main_image` (string nullable — path storage), `dress_code` (string nullable), `contact_name` (string nullable), `contact_phone` (string nullable), `opening_greeting` (text), `enable_palembang_adat` (boolean default `false`), `palembang_greeting` (text nullable), `palembang_pantun` (text nullable), `closing_greeting` (text nullable), `rundown` (JSON nullable — array `[{time, title, description}]`), `is_active` (boolean default `true`), `timestamps`.
4. **`event_galleries`** *(Tabel pendukung galeri foto acara — Keputusan Builder)*
   - `id`, `event_id` (FK `events.id` cascade), `image_path`, `caption` (string nullable), `sort_order` (unsigned smallint default 0), `timestamps`.
5. **`guests`**
   - `id`, `event_id` (FK `events.id` cascade), `name`, `whatsapp` (string 30 nullable), `category` (string 60 default `'Umum'`), `address_or_institution` (string 255 nullable), `allocated_pax` (unsigned smallint default 2), `timestamps`.
   - Index pada `(event_id, category)` dan `(event_id, name)`.
6. **`invitations`**
   - `id`, `event_id` (FK `events.id` cascade), `guest_id` (FK `guests.id` cascade, unique), `unique_code` (string 32 unique — format `[4-HURUF-PREFIX]-[6-KARAKTER-ACAK-AMAN]`, mis. `ARIF-8K4M9P`, dihasilkan dengan `random_bytes` / alfabet non-ambigu tanpa mengekspos ID), `delivery_status` (`enum/string`: `pending`, `sent`, default `pending`), `sent_at` (datetime nullable), `is_active` (boolean default `true`), `opened_at` (datetime nullable — waktu pertama dibuka), `last_opened_at` (datetime nullable), `visit_count` (unsigned integer default 0), `timestamps`.
7. **`rsvps`**
   - `id`, `event_id` (FK `events.id` cascade), `invitation_id` (FK `invitations.id` cascade, unique — satu baris konfirmasi aktif per undangan yang dapat diperbarui tamu), `guest_name`, `status` (`attending`, `not_attending`, `uncertain`), `total_guests` (unsigned smallint default 0 — otomatis `0` bila `not_attending`/`uncertain`), `notes` (text nullable), `confirmed_at` (datetime), `timestamps`.
8. **`guest_messages`**
   - `id`, `event_id` (FK `events.id` cascade), `invitation_id` (FK `invitations.id` nullOnDelete), `sender_name`, `message` (text), `is_visible` (boolean default `true`), `timestamps`.
9. **`invitation_views`**
   - `id`, `event_id` (FK `events.id` cascade), `invitation_id` (FK `invitations.id` cascade), `ip_address` (string 45 nullable), `user_agent` (string 500 nullable), `viewed_at` (datetime).
   - Index pada `(invitation_id, viewed_at)` dan `(event_id, viewed_at)`.

### D. Rincian Alur Modul & Keputusan Teknis Builder

1. **Autentikasi & Otorisasi Admin**:
   - Login khusus Admin di `/login` (email & password, rate-limited 5 percobaan/menit), logout POST `/logout`.
   - Middleware `role:admin` melindungi seluruh grup `/admin/*`. Tamu tidak pernah memiliki session login Admin dan tidak dapat menebak data penerima lain.
2. **Manajemen Acara & Preview Template**:
   - Form pembuatan/edit acara memiliki repeater dinamis Alpine.js untuk **Susunan Acara (Rundown)**, unggah gambar utama & multi-foto galeri (disimpan di disk `public` dengan validasi tipe gambar `jpg,jpeg,png,webp` maks 4MB), serta toggle **Nuansa Bahasa & Adat Palembang** lengkap dengan preset contoh salam adat (*"Tabik Pun..."* / ungkapan hormat Palembang) dan pantun khas Palembang yang bisa langsung dipakai atau disunting Admin.
   - Halaman **Manajemen Tema** menampilkan kartu visual ke-5 template Palembang; Admin dapat membuka **Live Preview** (`/admin/events/{event}/preview?template={slug}`) untuk melihat tampilan acara dengan template mana pun menggunakan data tamu simulasi tanpa mencatat `invitation_views`.
3. **Manajemen Penerima, Distribusi Manual & Import Excel**:
   - Saat Admin menambahkan tamu (manual maupun lewat Import Excel), sistem otomatis membuat record `invitations` dengan `unique_code` unik.
   - Tersedia fitur **Generate Ulang Kode** (opsional jika link bocor), toggle **Aktif/Nonaktif Link**, filter berdasarkan Acara, Kategori Tamu, Status Pengiriman, dan Status RSVP, serta pencarian nama/kode.
   - Untuk memudahkan pengiriman manual oleh Admin:
     - Tombol **Salin Link** (`domain/invitation/ARIF-8K4M9P`).
     - Tombol **Salin Pesan Undangan** (menyalin teks sopan yang sudah terisi nama tamu, nama acara, tanggal, dan link personal).
     - Tombol **Tandai Terkirim / Belum Terkirim** (mengubah `delivery_status` & `sent_at` via AJAX/POST; juga mendukung aksi *Tandai Terkirim* massal untuk baris terpilih).
     - Pintasan opsional ikon buka chat `https://wa.me/{nomor}?text=...` di tab baru jika nomor WhatsApp diisi (murni tautan browser klien, tanpa API).
   - **Import Excel**: Mendukung unggah `.xlsx` dan `.csv` menggunakan `PhpSpreadsheet` (kolom: `Nama Penerima`, `Nomor WhatsApp`, `Kategori`, `Alamat/Instansi`, `Kuota Tamu`) lengkap dengan tombol **Unduh Template Excel Contoh** dan laporan jumlah baris berhasil/dilewati.
   - **Unduh Daftar Penerima**: Export `.xlsx` berisi seluruh daftar penerima beserta kode unik dan URL link undangan personalnya sehingga Admin mudah menyalin/mengirim manual dari spreadsheet bila diinginkan.
4. **Halaman Undangan Penerima (`/invitation/{unique_code}`)**:
   - Jika `invitation.is_active == false` atau `event.is_active == false`, tampilkan halaman khusus *"Tautan Undangan Tidak Aktif"* yang tetap rapi (HTTP 403) dan blokir pengiriman RSVP/ucapan.
   - Saat halaman aktif dibuka oleh pengunjung publik (bukan mode preview Admin): catat log di `invitation_views`, set `opened_at` bila belum pernah dibuka, perbarui `last_opened_at`, dan increment `visit_count`. *(Debounced per session 15 menit agar refresh beruntun tidak menggelembungkan statistik kunjungan secara palsu — Keputusan Builder).*
   - Fitur Kalender mendukung dua opsi sekaligus: tombol **Simpan ke Google Calendar** (deep link URL) dan **Unduh File Kalender (`.ics`)** untuk Apple/Outlook.
   - Pengiriman form **RSVP** dapat sekaligus menyertakan **Pesan/Ucapan** (tersimpan ke `rsvps` dan bila kolom ucapan diisi juga otomatis tampil di `guest_messages`), serta tamu tetap bisa mengirim ucapan tambahan di bagian **Buku Tamu**. Respons JSON ditampilkan dengan **SweetAlert2** bertema warna Songket, dan daftar ucapan langsung bertambah di layar tanpa reload halaman.
5. **Laporan, Statistik & Export**:
   - Halaman Laporan Admin menampilkan metrik keseluruhan maupun per-acara: Total Penerima, Undangan Terkirim, Undangan Dibuka, Total Konfirmasi RSVP, Total Tamu Hadir (`SUM(total_guests)` untuk status `attending`), Total Tamu Tidak Hadir, Total Belum Memastikan, serta tabel khusus **Daftar Penerima yang Belum Konfirmasi RSVP**.
   - **Export Excel (`.xlsx`)**: Multi-ringkasan atau sheet lengkap daftar tamu, status buka, status RSVP, jumlah hadir, dan waktu konfirmasi.
   - **Export PDF (`DomPDF`)**: Dokumen laporan resmi ber-kop elegan Palembang dengan ringkasan statistik kotak metrik dan tabel rekapitulasi kehadiran siap cetak.

---

## 6. Ruang Lingkup yang Diserahkan kepada Builder

- Penataan komponen internal Blade, struktur service/action class untuk Import/Export Excel dan generator kode unik, detail kurva animasi CSS (`cubic-bezier`), penyusunan data contoh (Seeder) realistis bertema Palembang agar dashboard langsung terisi data uji yang kaya, serta cakupan Feature Test PHPUnit untuk seluruh alur kritis.

