<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\InvitationTemplate;
use App\Models\Rsvp;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\TemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class AdminReportAndExportTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Event $event;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(TemplateSeeder::class);
        $this->admin = User::factory()->create(['role' => 'admin']);
        $template = InvitationTemplate::firstOrFail();

        $this->event = Event::create([
            'user_id' => $this->admin->id,
            'invitation_template_id' => $template->id,
            'event_type' => 'wedding',
            'event_name' => 'Resepsi Sriwijaya',
            'organizer_name' => 'Keluarga Besar Palembang',
            'invitation_title' => 'Undangan Kehormatan',
            'slug' => 'resepsi-sriwijaya',
            'event_date' => now()->addDays(15),
            'location_name' => 'Griya Agung Palembang',
            'location_address' => 'Palembang',
            'is_active' => true,
        ]);

        $g1 = Guest::create(['event_id' => $this->event->id, 'name' => 'Tamu Hadir', 'category' => 'VIP']);
        $g2 = Guest::create(['event_id' => $this->event->id, 'name' => 'Tamu Tidak Hadir', 'category' => 'Keluarga']);
        $g3 = Guest::create(['event_id' => $this->event->id, 'name' => 'Tamu Belum Konfirmasi', 'category' => 'Umum']);

        $inv1 = Invitation::create([
            'event_id' => $this->event->id,
            'guest_id' => $g1->id,
            'unique_code' => 'HADR-234567',
            'delivery_status' => 'sent',
            'opened_at' => now(),
            'visit_count' => 2,
        ]);
        $inv2 = Invitation::create([
            'event_id' => $this->event->id,
            'guest_id' => $g2->id,
            'unique_code' => 'TIDK-234567',
            'delivery_status' => 'sent',
            'opened_at' => now(),
            'visit_count' => 1,
        ]);
        Invitation::create([
            'event_id' => $this->event->id,
            'guest_id' => $g3->id,
            'unique_code' => 'BELM-234567',
            'delivery_status' => 'pending',
        ]);

        Rsvp::create([
            'event_id' => $this->event->id,
            'invitation_id' => $inv1->id,
            'guest_name' => 'Tamu Hadir',
            'status' => 'attending',
            'total_guests' => 4,
            'confirmed_at' => now(),
        ]);

        Rsvp::create([
            'event_id' => $this->event->id,
            'invitation_id' => $inv2->id,
            'guest_name' => 'Tamu Tidak Hadir',
            'status' => 'not_attending',
            'total_guests' => 0,
            'confirmed_at' => now(),
        ]);
    }

    public function test_report_page_computes_exact_attendance_metrics_and_unconfirmed_list(): void
    {
        $response = $this->actingAs($this->admin)
            ->get('/admin/reports?event_id=' . $this->event->id);

        $response->assertOk()
            ->assertSee('Tamu Belum Konfirmasi')
            ->assertViewHas('reportStats', function (array $stats): bool {
                return $stats['total_recipients'] === 3
                    && $stats['opened_invitations'] === 2
                    && $stats['confirmed_rsvps'] === 2
                    && $stats['attending_guests'] === 4
                    && $stats['not_attending_rsvps'] === 1
                    && $stats['unconfirmed_count'] === 1;
            });
    }

    public function test_report_excel_export_streams_valid_xlsx_workbook(): void
    {
        $response = $this->actingAs($this->admin)
            ->get('/admin/reports/export/excel?event_id=' . $this->event->id);

        $response->assertOk();

        $content = $response->streamedContent();
        $tmpFile = tempnam(sys_get_temp_dir(), 'rep_') . '.xlsx';
        file_put_contents($tmpFile, $content);

        $spreadsheet = IOFactory::load($tmpFile);
        @unlink($tmpFile);

        $flat = json_encode($spreadsheet->getActiveSheet()->toArray(), JSON_UNESCAPED_SLASHES);
        $this->assertStringContainsString('Tamu Hadir', $flat);
        $this->assertStringContainsString('Tamu Belum Konfirmasi', $flat);
    }

    public function test_report_pdf_export_streams_valid_pdf_document(): void
    {
        $response = $this->actingAs($this->admin)
            ->get('/admin/reports/export/pdf?event_id=' . $this->event->id);

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('Content-Type'));
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_database_seeder_populates_palembang_demo_data_cleanly(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseHas('users', ['email' => 'admin@sriwijayainvite.id', 'role' => 'admin']);
        $this->assertGreaterThanOrEqual(3, Event::count());
        $this->assertGreaterThanOrEqual(6, Invitation::count());
        $this->assertDatabaseHas('invitations', ['unique_code' => 'ARIF-001PLG']);
    }
}

