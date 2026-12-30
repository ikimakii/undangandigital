<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Guest;
use App\Models\GuestMessage;
use App\Models\Invitation;
use App\Models\InvitationTemplate;
use App\Models\InvitationView;
use App\Models\Rsvp;
use App\Models\User;
use Illuminate\Database\Seeder;

class PalembangDemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->where('email', 'admin@sriwijayainvite.id')->firstOrFail();

        $royal = InvitationTemplate::query()->where('slug', 'palembang-royal-songket')->firstOrFail();
        $sriwijaya = InvitationTemplate::query()->where('slug', 'sriwijaya-classic')->firstOrFail();
        $ampera = InvitationTemplate::query()->where('slug', 'ampera-elegant')->firstOrFail();

        $wedding = Event::query()->updateOrCreate(
            ['slug' => 'resepsi-raden-bagus-nyimas-ayu'],
            [
                'user_id' => $admin->id,
                'invitation_template_id' => $royal->id,
                'event_type' => 'wedding',
                'event_name' => 'Raden Bagus Pratama & Nyimas Ayu Maharani',
                'organizer_name' => 'Keluarga Besar Kms. H. Mahmud Badaruddin & R.H. Hasan',
                'invitation_title' => 'Resepsi Agung Pernikahan Adat Palembang',
                'event_date' => now()->addDays(30)->setTime(10, 0),
                'event_end_date' => now()->addDays(30)->setTime(14, 0),
                'location_name' => 'Griya Agung Sumatera Selatan',
                'location_address' => 'Jl. Demang Lebar Daun No. 9, Ilir Barat I, Kota Palembang, Sumatera Selatan',
                'google_maps_url' => 'https://maps.google.com/?q=Griya+Agung+Palembang',
                'description' => 'Dengan memohon ridho Allah Subhanahu Wa Ta’ala, kami bermaksud menyelenggarakan akad nikah dan resepsi pernikahan putra-putri kami dalam balutan adat Palembang Darussalam.',
                'dress_code' => 'Busana Adat Palembang / Tenun Songket / Batik Formal',
                'contact_name' => 'Kms. Arif Budiman',
                'contact_phone' => '6281271001122',
                'opening_greeting' => 'Assalamualaikum Warahmatullahi Wabarakatuh. Tanpa mengurangi rasa hormat, kami mengundang Bapak/Ibu/Saudara/i untuk hadir memberikan doa restu pada hari bahagia kami.',
                'enable_palembang_adat' => true,
                'palembang_greeting' => 'Tabik pun, salam takzim serta hormat kami dari Bumi Sriwijaya, Palembang Darussalam.',
                'palembang_pantun' => "Tenun songket benang keemasan,\nDipakai anggun di tepian Musi.\nKehadiran Bapak/Ibu kami nantikan,\nMenjadi doa restu yang paling berarti.",
                'closing_greeting' => 'Merupakan suatu kehormatan dan kebahagiaan mendalam bagi keluarga besar kami apabila Bapak/Ibu/Saudara/i berkenan hadir.',
                'rundown' => [
                    ['time' => '08:30 - 09:45 WIB', 'title' => 'Prosesi Akad Nikah & Cacap-cacapan', 'description' => 'Prosesi sakral akad nikah adat Palembang'],
                    ['time' => '10:30 - 11:00 WIB', 'title' => 'Tari Gending Sriwijaya & Tepak Sirih', 'description' => 'Penyambutan tamu kehormatan'],
                    ['time' => '11:00 - 14:00 WIB', 'title' => 'Ramah Tamah & Jamuan Hidangan Khas Palembang', 'description' => 'Ballroom Utama Griya Agung'],
                ],
                'is_active' => true,
            ]
        );

        $official = Event::query()->updateOrCreate(
            ['slug' => 'malam-apresiasi-budaya-sriwijaya'],
            [
                'user_id' => $admin->id,
                'invitation_template_id' => $sriwijaya->id,
                'event_type' => 'official',
                'event_name' => 'Malam Penganugerahan & Apresiasi Wastra Sriwijaya',
                'organizer_name' => 'Dewan Kerajinan & Kebudayaan Sumatera Selatan',
                'invitation_title' => 'Undangan Kehormatan Instansi',
                'event_date' => now()->addDays(18)->setTime(19, 0),
                'event_end_date' => now()->addDays(18)->setTime(22, 0),
                'location_name' => 'Museum Sultan Mahmud Badaruddin II',
                'location_address' => 'Jl. Sultan Mahmud Badaruddin, 19 Ilir, Kota Palembang, Sumatera Selatan',
                'google_maps_url' => 'https://maps.google.com/?q=Museum+Sultan+Mahmud+Badaruddin+II+Palembang',
                'description' => 'Penghormatan atas dedikasi para maestro pengrajin tenun Songket dan pelestari budaya Bumi Sriwijaya.',
                'dress_code' => 'Jas Nasional / Wastra Nusantara Songket',
                'contact_name' => 'Sekretariat Panitia',
                'contact_phone' => '6281178009900',
                'opening_greeting' => 'Salam sejahtera dan hormat kami sampaikan. Kehadiran Bapak/Ibu merupakan wujud dukungan nyata terhadap pelestarian warisan luhur Sumatera Selatan.',
                'enable_palembang_adat' => true,
                'palembang_greeting' => 'Tabik pun, menjunjung tinggi marwah budaya Bumi Sriwijaya.',
                'palembang_pantun' => "Perahu kajang menyusur Musi,\nSinggah sebentar di Benteng Kuto Besak.\nWarisan leluhur kita lestari,\nHarum namanya sepanjang jejak.",
                'closing_greeting' => 'Atas perhatian dan kehadiran Bapak/Ibu tepat pada waktunya, kami haturkan terima kasih.',
                'rundown' => [
                    ['time' => '19:00 WIB', 'title' => 'Registrasi & Galeri Songket Kuno', 'description' => 'Serambi Utama Museum'],
                    ['time' => '19:45 WIB', 'title' => 'Sambutan & Penganugerahan Maestro', 'description' => 'Panggung Kehormatan'],
                    ['time' => '21:00 WIB', 'title' => 'Jamuan Makan Malam Khas Palembang', 'description' => 'Pelataran Tepian Musi'],
                ],
                'is_active' => true,
            ]
        );

        $graduation = Event::query()->updateOrCreate(
            ['slug' => 'syukuran-wisuda-keluarga-ampera'],
            [
                'user_id' => $admin->id,
                'invitation_template_id' => $ampera->id,
                'event_type' => 'graduation',
                'event_name' => 'Syukuran Wisuda Dokter & Silaturahmi Keluarga',
                'organizer_name' => 'Keluarga Drs. Mgs. Hendra Wijaya, M.Si.',
                'invitation_title' => 'Undangan Syukuran Keluarga',
                'event_date' => now()->addDays(12)->setTime(11, 30),
                'event_end_date' => now()->addDays(12)->setTime(15, 0),
                'location_name' => 'The Aryaduta Palembang Ballroom',
                'location_address' => 'Jl. POM IX, Lorok Pakjo, Kec. Ilir Barat I, Kota Palembang',
                'google_maps_url' => 'https://maps.google.com/?q=Aryaduta+Palembang',
                'description' => 'Ungkapan rasa syukur atas kelulusan putra kami serta mempererat tali silaturahmi kerabat di Kota Palembang.',
                'dress_code' => 'Smart Casual / Batik Bernuansa Hangat',
                'contact_name' => 'Mgs. Hendra Wijaya',
                'contact_phone' => '6281367001234',
                'opening_greeting' => 'Assalamualaikum Warahmatullahi Wabarakatuh. Kami mengundang kerabat dan sahabat untuk berbagi kebahagiaan dalam acara syukuran keluarga kami.',
                'enable_palembang_adat' => true,
                'palembang_greeting' => 'Salam hangat kekeluargaan dari tepian Jembatan Ampera.',
                'palembang_pantun' => "Megah berdiri Jembatan Ampera,\nLampu berpijar indah di petang.\nSyukur terucap bersama keluarga,\nBahagia hati Bapak/Ibu datang.",
                'closing_greeting' => 'Kehadiran dan doa tulus Bapak/Ibu/Saudara/i menjadi pelengkap kebahagiaan kami.',
                'rundown' => [
                    ['time' => '11:30 WIB', 'title' => 'Pembukaan & Doa Syukur', 'description' => 'Dipimpin sesepuh keluarga'],
                    ['time' => '12:15 WIB', 'title' => 'Santap Siang & Ramah Tamah', 'description' => 'Hidangan Nusantara & Palembang'],
                ],
                'is_active' => true,
            ]
        );

        $demoGuests = [
            [$wedding, 'Kms. H. Arif Budiman & Keluarga', '6281271112233', 'VIP', 'Pemprov Sumatera Selatan', 'ARIF-001PLG', 'sent', true, 'attending', 3, 'Selamat berbahagia untuk kedua mempelai, semoga menjadi keluarga sakinah mawaddah warahmah!'],
            [$wedding, 'Nyimas Hj. Siti Rahmah', '6281367009988', 'Keluarga', 'Ilir Barat I, Palembang', 'SITI-002PLG', 'sent', true, 'attending', 4, 'Barakallahu lakuma, semoga adat dan berkah selalu menyertai.'],
            [$wedding, 'Drs. R.M. Zulkifli Hasan', '6281178004455', 'Instansi', 'Bank Sumsel Babel', 'ZULK-003PLG', 'sent', true, null, 0, null],
            [$wedding, 'Prof. Dr. Ir. Bambang Suryono', '6281278990011', 'VIP', 'Universitas Sriwijaya', 'BAMB-004PLG', 'pending', false, null, 0, null],
            [$official, 'Ir. H. Hendra Gunawan, M.T.', '628117102233', 'Instansi', 'Dinas Kebudayaan Palembang', 'HEND-005PLG', 'sent', true, 'attending', 2, 'Sukses selalu bagi pelestarian wastra Songket Sriwijaya.'],
            [$official, 'Dra. Nyimas Rina Kartika', '628127334455', 'VIP', 'Galeri Songket Ilir', 'RINA-006PLG', 'sent', true, 'not_attending', 0, 'Mohon maaf sedang bertugas di luar kota, sukses untuk malam penganugerahan.'],
            [$graduation, 'Mgs. Muhammad Iqbal, S.T.', '628136889900', 'Keluarga', 'Seberang Ulu, Palembang', 'IQBL-007PLG', 'sent', true, 'attending', 2, 'Selamat atas gelar dokternya, semoga amanah mengabdi untuk masyarakat Sumsel!'],
        ];

        foreach ($demoGuests as [$ev, $name, $wa, $cat, $addr, $code, $delivery, $opened, $rsvpStatus, $pax, $wish]) {
            $existingInv = Invitation::query()->where('unique_code', $code)->first();
            if ($existingInv) {
                continue;
            }

            $guest = Guest::query()->create([
                'event_id' => $ev->id,
                'name' => $name,
                'whatsapp' => $wa,
                'category' => $cat,
                'address_or_institution' => $addr,
                'allocated_pax' => max(2, $pax),
            ]);

            $inv = Invitation::query()->create([
                'event_id' => $ev->id,
                'guest_id' => $guest->id,
                'unique_code' => $code,
                'delivery_status' => $delivery,
                'sent_at' => $delivery === 'sent' ? now()->subDays(2) : null,
                'is_active' => true,
                'opened_at' => $opened ? now()->subDay() : null,
                'last_opened_at' => $opened ? now()->subHours(4) : null,
                'visit_count' => $opened ? 2 : 0,
            ]);

            if ($opened) {
                InvitationView::query()->create([
                    'event_id' => $ev->id,
                    'invitation_id' => $inv->id,
                    'ip_address' => '127.0.0.1',
                    'user_agent' => 'SriwijayaDemoSeeder/1.0',
                    'viewed_at' => now()->subDay(),
                ]);
            }

            if ($rsvpStatus !== null) {
                Rsvp::query()->create([
                    'event_id' => $ev->id,
                    'invitation_id' => $inv->id,
                    'guest_name' => $name,
                    'status' => $rsvpStatus,
                    'total_guests' => $rsvpStatus === 'attending' ? $pax : 0,
                    'notes' => $wish,
                    'confirmed_at' => now()->subHours(3),
                ]);
            }

            if ($wish) {
                GuestMessage::query()->create([
                    'event_id' => $ev->id,
                    'invitation_id' => $inv->id,
                    'sender_name' => $name,
                    'message' => $wish,
                    'is_visible' => true,
                ]);
            }
        }
    }
}
