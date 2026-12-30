<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\InvitationTemplate;
use App\Models\Rsvp;
use App\Models\User;
use Database\Seeders\TemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminEventAndPreviewTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(TemplateSeeder::class);
        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    public function test_dashboard_displays_real_invitation_and_attendance_aggregates(): void
    {
        $template = InvitationTemplate::firstOrFail();
        $event = Event::create([
            'user_id' => $this->admin->id,
            'invitation_template_id' => $template->id,
            'event_type' => 'wedding',
            'event_name' => 'Pernikahan Adat Raden & Nyimas',
            'organizer_name' => 'Keluarga Besar Palembang',
            'invitation_title' => 'Resepsi Agung Pernikahan',
            'slug' => 'resepsi-raden-nyimas',
            'event_date' => now()->addDays(14),
            'location_name' => 'Griya Agung Palembang',
            'location_address' => 'Jl. Demang Lebar Daun, Palembang',
            'is_active' => true,
        ]);

        $g1 = Guest::create(['event_id' => $event->id, 'name' => 'Tamu Satu', 'category' => 'VIP']);
        $g2 = Guest::create(['event_id' => $event->id, 'name' => 'Tamu Dua', 'category' => 'Keluarga']);

        $inv1 = Invitation::create([
            'event_id' => $event->id,
            'guest_id' => $g1->id,
            'unique_code' => 'TAMU-234567',
            'delivery_status' => 'sent',
            'sent_at' => now(),
            'opened_at' => now(),
            'visit_count' => 2,
        ]);

        Invitation::create([
            'event_id' => $event->id,
            'guest_id' => $g2->id,
            'unique_code' => 'TAMU-89ABCD',
            'delivery_status' => 'pending',
        ]);

        Rsvp::create([
            'event_id' => $event->id,
            'invitation_id' => $inv1->id,
            'guest_name' => 'Tamu Satu',
            'status' => 'attending',
            'total_guests' => 3,
            'confirmed_at' => now(),
        ]);

        $response = $this->actingAs($this->admin)->get('/admin/dashboard');

        $response->assertOk()
            ->assertSee('Pernikahan Adat Raden & Nyimas')
            ->assertViewHas('stats', function (array $stats): bool {
                return $stats['total_invitations'] === 2
                    && $stats['sent_invitations'] === 1
                    && $stats['opened_invitations'] === 1
                    && $stats['total_rsvps'] === 1
                    && $stats['attending_guests_sum'] === 3
                    && $stats['active_events'] === 1;
            });
    }

    public function test_admin_can_create_and_update_event_with_rundown_gallery_and_palembang_culture(): void
    {
        Storage::fake('public');
        $template = InvitationTemplate::where('slug', 'palembang-royal-songket')->firstOrFail();

        $payload = [
            'invitation_template_id' => $template->id,
            'event_type' => 'wedding',
            'event_name' => 'Ngunduh Mantu Adat Palembang',
            'organizer_name' => 'Keluarga Kms. H. Ahmad',
            'invitation_title' => 'Resepsi Pernikahan Putra-Putri Kami',
            'event_date' => '2027-02-14 09:00:00',
            'event_end_date' => '2027-02-14 14:00:00',
            'location_name' => 'Aryaduta Ballroom Palembang',
            'location_address' => 'Jl. POM IX, Kampus, Palembang',
            'google_maps_url' => 'https://maps.google.com/?q=-2.976,104.745',
            'google_maps_embed' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12" width="600"></iframe>',
            'description' => 'Merupakan kehormatan bagi kami apabila Bapak/Ibu berkenan hadir.',
            'dress_code' => 'Batik / Busana Adat Songket Palembang',
            'contact_name' => 'Kms. Arif',
            'contact_phone' => '081271112233',
            'opening_greeting' => 'Assalamualaikum Warahmatullahi Wabarakatuh',
            'enable_palembang_adat' => '1',
            'palembang_greeting' => 'Tabik pun, salam takzim dari Bumi Sriwijaya.',
            'palembang_pantun' => 'Kain songket benang emas, dipakai elok di hari raya.',
            'closing_greeting' => 'Atas kehadiran dan doa restunya kami ucapkan terima kasih.',
            'is_active' => '1',
            'rundown' => [
                ['time' => '09:00 WIB', 'title' => 'Akad Nikah', 'description' => 'Prosesi akad nikah sakral'],
                ['time' => '11:00 WIB', 'title' => 'Resepsi & Tari Gending Sriwijaya', 'description' => 'Penyambutan tamu kehormatan'],
            ],
            'main_image' => UploadedFile::fake()->image('cover.jpg', 1200, 800),
            'galleries' => [
                UploadedFile::fake()->image('galeri1.jpg', 800, 600),
                UploadedFile::fake()->image('galeri2.jpg', 800, 600),
            ],
        ];

        $response = $this->actingAs($this->admin)->post('/admin/events', $payload);

        $event = Event::firstOrFail();
        $response->assertRedirect(route('admin.events.show', $event));

        $this->assertSame('https://www.google.com/maps/embed?pb=!1m18!1m12', $event->google_maps_embed);
        $this->assertTrue($event->enable_palembang_adat);
        $this->assertCount(2, $event->rundown);
        $this->assertNotNull($event->main_image);
        Storage::disk('public')->assertExists($event->main_image);
        $this->assertCount(2, $event->galleries);
    }

    public function test_unsafe_google_maps_embed_input_is_stripped_to_null(): void
    {
        $template = InvitationTemplate::firstOrFail();

        $this->actingAs($this->admin)->post('/admin/events', [
            'invitation_template_id' => $template->id,
            'event_type' => 'seminar',
            'event_name' => 'Seminar Budaya Sriwijaya',
            'organizer_name' => 'Dinas Kebudayaan Palembang',
            'invitation_title' => 'Undangan Seminar Nasional',
            'event_date' => '2027-03-10 08:30:00',
            'location_name' => 'Museum Sultan Mahmud Badaruddin II',
            'location_address' => 'Jl. Sultan Mahmud Badaruddin, Palembang',
            'google_maps_embed' => '<iframe src="javascript:alert(1)"></iframe><script>evil()</script>',
            'is_active' => '1',
        ])->assertRedirect();

        $event = Event::firstOrFail();
        $this->assertNull($event->google_maps_embed);
    }

    public function test_admin_can_preview_unpublished_event_with_template_override_without_recording_views(): void
    {
        $defaultTemplate = InvitationTemplate::where('slug', 'palembang-royal-songket')->firstOrFail();

        $event = Event::create([
            'user_id' => $this->admin->id,
            'invitation_template_id' => $defaultTemplate->id,
            'event_type' => 'official',
            'event_name' => 'Malam Apresiasi Sriwijaya',
            'organizer_name' => 'Pemkot Palembang',
            'invitation_title' => 'Undangan Kehormatan',
            'slug' => 'malam-apresiasi-sriwijaya',
            'event_date' => now()->addDays(20),
            'location_name' => 'Benteng Kuto Besak',
            'location_address' => 'Palembang, Sumatera Selatan',
            'is_active' => false,
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.events.preview', ['event' => $event, 'template' => 'sriwijaya-classic']));

        $response->assertOk()
            ->assertSee('Malam Apresiasi Sriwijaya')
            ->assertSee('sriwijaya-classic');

        $this->assertDatabaseCount('invitation_views', 0);
    }
}

