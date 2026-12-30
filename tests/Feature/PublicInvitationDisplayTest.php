<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\InvitationTemplate;
use App\Models\User;
use Database\Seeders\TemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicInvitationDisplayTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(TemplateSeeder::class);
        $this->admin = User::factory()->create(['role' => 'admin']);
    }

    public function test_all_five_palembang_templates_render_distinct_layouts_and_personal_recipient_details(): void
    {
        $templates = InvitationTemplate::all();
        $this->assertCount(5, $templates);

        foreach ($templates as $index => $template) {
            $event = Event::create([
                'user_id' => $this->admin->id,
                'invitation_template_id' => $template->id,
                'event_type' => 'wedding',
                'event_name' => "Resepsi Agung {$template->name}",
                'organizer_name' => 'Keluarga Besar Kemas Mahmud',
                'invitation_title' => 'Walimatul Ursy',
                'slug' => "acara-{$template->slug}",
                'event_date' => now()->addDays(25),
                'location_name' => 'Griya Agung Palembang',
                'location_address' => 'Jl. Demang Lebar Daun, Palembang',
                'google_maps_url' => 'https://maps.google.com/?q=Griya+Agung+Palembang',
                'dress_code' => 'Tenun Songket / Batik Formal',
                'contact_name' => 'Kms. Arif',
                'contact_phone' => '6281271001122',
                'opening_greeting' => 'Assalamualaikum Warahmatullahi Wabarakatuh',
                'enable_palembang_adat' => true,
                'palembang_greeting' => 'Tabik pun salam takzim Sriwijaya.',
                'palembang_pantun' => 'Tenun songket benang keemasan.',
                'closing_greeting' => 'Terima kasih atas doa restunya.',
                'rundown' => [
                    ['time' => '09:00 WIB', 'title' => 'Prosesi Akad', 'description' => 'Ruang Utama'],
                ],
                'is_active' => true,
            ]);

            $guest = Guest::create([
                'event_id' => $event->id,
                'name' => "Nyimas Ayu {$index}",
                'category' => 'VIP',
            ]);

            $invitation = Invitation::create([
                'event_id' => $event->id,
                'guest_id' => $guest->id,
                'unique_code' => "AYU{$index}-234567",
                'delivery_status' => 'sent',
                'is_active' => true,
            ]);

            $response = $this->get("/invitation/{$invitation->unique_code}");

            $response->assertOk()
                ->assertSee("data-template=\"{$template->slug}\"", false)
                ->assertSee("data-layout-arch=\"{$template->slug}\"", false)
                ->assertSee("Nyimas Ayu {$index}")
                ->assertSee("Resepsi Agung {$template->name}")
                ->assertSee('Griya Agung Palembang')
                ->assertSee('Prosesi Akad')
                ->assertSee('Tenun Songket / Batik Formal')
                ->assertSee('Tabik pun salam takzim Sriwijaya.')
                ->assertSee('Tenun songket benang keemasan.')
                ->assertSee('Buka Undangan');
        }
    }

    public function test_palembang_cultural_greetings_are_hidden_when_disabled_by_admin(): void
    {
        $template = InvitationTemplate::firstOrFail();
        $event = Event::create([
            'user_id' => $this->admin->id,
            'invitation_template_id' => $template->id,
            'event_type' => 'seminar',
            'event_name' => 'Seminar Ekonomi Sumsel',
            'organizer_name' => 'Pemprov Sumsel',
            'invitation_title' => 'Undangan Seminar',
            'slug' => 'seminar-ekonomi-sumsel',
            'event_date' => now()->addDays(10),
            'location_name' => 'Hotel Aryaduta Palembang',
            'location_address' => 'Palembang',
            'enable_palembang_adat' => false,
            'palembang_greeting' => 'SALAM_ADAT_RAHASIA',
            'palembang_pantun' => 'PANTUN_ADAT_RAHASIA',
            'is_active' => true,
        ]);

        $guest = Guest::create(['event_id' => $event->id, 'name' => 'Bpk. Hendra']);
        $inv = Invitation::create([
            'event_id' => $event->id,
            'guest_id' => $guest->id,
            'unique_code' => 'HEND-234567',
            'is_active' => true,
        ]);

        $this->get("/invitation/{$inv->unique_code}")
            ->assertOk()
            ->assertSee('Seminar Ekonomi Sumsel')
            ->assertDontSee('SALAM_ADAT_RAHASIA')
            ->assertDontSee('PANTUN_ADAT_RAHASIA');
    }

    public function test_opening_invitation_records_first_open_and_debounces_repeated_session_refreshes(): void
    {
        $template = InvitationTemplate::firstOrFail();
        $event = Event::create([
            'user_id' => $this->admin->id,
            'invitation_template_id' => $template->id,
            'event_type' => 'family',
            'event_name' => 'Syukuran Keluarga',
            'organizer_name' => 'Keluarga Palembang',
            'invitation_title' => 'Undangan Syukuran',
            'slug' => 'syukuran-keluarga',
            'event_date' => now()->addDays(5),
            'location_name' => 'Bukit Besar Palembang',
            'location_address' => 'Palembang',
            'is_active' => true,
        ]);

        $guest = Guest::create(['event_id' => $event->id, 'name' => 'Raden Iqbal']);
        $inv = Invitation::create([
            'event_id' => $event->id,
            'guest_id' => $guest->id,
            'unique_code' => 'IQBL-234567',
            'is_active' => true,
        ]);

        $this->assertNull($inv->opened_at);

        $this->get("/invitation/{$inv->unique_code}")->assertOk();

        $inv->refresh();
        $this->assertNotNull($inv->opened_at);
        $this->assertSame(1, $inv->visit_count);
        $this->assertDatabaseCount('invitation_views', 1);

        // Immediate refresh in same session within 15 minutes does NOT inflate count
        $this->get("/invitation/{$inv->unique_code}")->assertOk();

        $inv->refresh();
        $this->assertSame(1, $inv->visit_count);
        $this->assertDatabaseCount('invitation_views', 1);
    }

    public function test_deactivated_invitation_or_inactive_event_returns_403_inactive_screen(): void
    {
        $template = InvitationTemplate::firstOrFail();
        $event = Event::create([
            'user_id' => $this->admin->id,
            'invitation_template_id' => $template->id,
            'event_type' => 'birthday',
            'event_name' => 'Ulang Tahun',
            'organizer_name' => 'Keluarga',
            'invitation_title' => 'Undangan',
            'slug' => 'ulang-tahun',
            'event_date' => now()->addDays(7),
            'location_name' => 'Palembang',
            'location_address' => 'Palembang',
            'is_active' => true,
        ]);

        $guest = Guest::create(['event_id' => $event->id, 'name' => 'Tamu Nonaktif']);
        $inv = Invitation::create([
            'event_id' => $event->id,
            'guest_id' => $guest->id,
            'unique_code' => 'NONA-234567',
            'is_active' => false,
        ]);

        $this->get("/invitation/{$inv->unique_code}")
            ->assertForbidden()
            ->assertSee('Tautan Undangan Tidak Aktif');
    }

    public function test_ics_calendar_download_returns_valid_icalendar_payload(): void
    {
        $template = InvitationTemplate::firstOrFail();
        $event = Event::create([
            'user_id' => $this->admin->id,
            'invitation_template_id' => $template->id,
            'event_type' => 'graduation',
            'event_name' => 'Syukuran Wisuda Unsri',
            'organizer_name' => 'Keluarga',
            'invitation_title' => 'Undangan Syukuran',
            'slug' => 'syukuran-wisuda-unsri',
            'event_date' => now()->addDays(12),
            'location_name' => 'Palembang Icon',
            'location_address' => 'Jl. POM IX Palembang',
            'is_active' => true,
        ]);

        $guest = Guest::create(['event_id' => $event->id, 'name' => 'Dr. Rina']);
        $inv = Invitation::create([
            'event_id' => $event->id,
            'guest_id' => $guest->id,
            'unique_code' => 'RINA-234567',
            'is_active' => true,
        ]);

        $response = $this->get("/invitation/{$inv->unique_code}/calendar.ics");

        $response->assertOk()
            ->assertSee('BEGIN:VCALENDAR')
            ->assertSee('Syukuran Wisuda Unsri');
    }
}
