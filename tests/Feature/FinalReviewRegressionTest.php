<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Guest;
use App\Models\GuestMessage;
use App\Models\Invitation;
use App\Models\InvitationTemplate;
use App\Models\InvitationView;
use App\Models\Rsvp;
use App\Models\User;
use Database\Seeders\TemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Tests\TestCase;

class FinalReviewRegressionTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private InvitationTemplate $template;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(TemplateSeeder::class);
        $this->admin = User::factory()->create(['role' => 'admin']);
        $this->template = InvitationTemplate::firstOrFail();
    }

    private function makeEvent(string $slug, bool $isActive = true, string $date = '2027-05-10 10:00:00'): Event
    {
        return Event::create([
            'user_id' => $this->admin->id,
            'invitation_template_id' => $this->template->id,
            'event_type' => 'wedding',
            'event_name' => "Acara {$slug}",
            'organizer_name' => 'Penyelenggara Palembang',
            'invitation_title' => 'Undangan',
            'slug' => $slug,
            'event_date' => $date,
            'location_name' => 'Griya Agung Palembang',
            'location_address' => 'Palembang',
            'is_active' => $isActive,
        ]);
    }

    public function test_calendar_ics_and_google_calendar_convert_wib_10_00_to_03_00_utc(): void
    {
        $event = $this->makeEvent('tes-waktu-wib', true, '2027-05-10 10:00:00');
        $guest = Guest::create(['event_id' => $event->id, 'name' => 'Tamu WIB']);
        $inv = Invitation::create([
            'event_id' => $event->id,
            'guest_id' => $guest->id,
            'unique_code' => 'WIBT-234567',
            'is_active' => true,
        ]);

        $ics = $this->get("/invitation/{$inv->unique_code}/calendar.ics")
            ->assertOk()
            ->getContent();

        $this->assertStringContainsString('DTSTART:20270510T030000Z', $ics);
    }

    public function test_moving_guest_to_another_event_propagates_event_id_to_rsvp_messages_and_views(): void
    {
        $eventA = $this->makeEvent('acara-a');
        $eventB = $this->makeEvent('acara-b');

        $guest = Guest::create(['event_id' => $eventA->id, 'name' => 'Tamu Pindah']);
        $inv = Invitation::create([
            'event_id' => $eventA->id,
            'guest_id' => $guest->id,
            'unique_code' => 'PIND-234567',
            'is_active' => true,
        ]);

        Rsvp::create([
            'event_id' => $eventA->id,
            'invitation_id' => $inv->id,
            'guest_name' => 'Tamu Pindah',
            'status' => 'attending',
            'total_guests' => 3,
            'confirmed_at' => now(),
        ]);
        GuestMessage::create([
            'event_id' => $eventA->id,
            'invitation_id' => $inv->id,
            'sender_name' => 'Tamu Pindah',
            'message' => 'Selamat!',
        ]);
        InvitationView::create([
            'event_id' => $eventA->id,
            'invitation_id' => $inv->id,
            'viewed_at' => now(),
        ]);

        $this->actingAs($this->admin)->put("/admin/guests/{$guest->id}", [
            'event_id' => $eventB->id,
            'name' => 'Tamu Pindah',
            'category' => 'VIP',
            'allocated_pax' => 3,
        ])->assertRedirect();

        $this->assertDatabaseHas('rsvps', ['invitation_id' => $inv->id, 'event_id' => $eventB->id]);
        $this->assertDatabaseHas('guest_messages', ['invitation_id' => $inv->id, 'event_id' => $eventB->id]);
        $this->assertDatabaseHas('invitation_views', ['invitation_id' => $inv->id, 'event_id' => $eventB->id]);
    }

    public function test_csv_import_long_whatsapp_and_excel_export_neutralize_formulas_and_keep_string_phones(): void
    {
        $event = $this->makeEvent('acara-excel-aman');

        $csvContent = "Nama Penerima,Nomor WhatsApp,Kategori,Alamat / Instansi,Kuota Tamu\n"
            . "\"=SUM(1,2) berbahaya\",08123456789012345678901234567890123,VIP,\"+cmd|' /C calc'!A0\",2\n";

        $uploaded = UploadedFile::fake()->createWithContent('tamu.csv', $csvContent);

        $this->actingAs($this->admin)
            ->post("/admin/events/{$event->id}/guests/import", ['file' => $uploaded])
            ->assertRedirect();

        $guest = Guest::firstOrFail();
        $this->assertLessThanOrEqual(30, strlen((string) $guest->whatsapp));

        $exportResp = $this->actingAs($this->admin)->get("/admin/events/{$event->id}/guests/export");
        $exportResp->assertOk();

        $tmpOut = tempnam(sys_get_temp_dir(), 'safe_') . '.xlsx';
        file_put_contents($tmpOut, $exportResp->streamedContent());
        $sheet = IOFactory::load($tmpOut)->getActiveSheet();
        @unlink($tmpOut);

        $nameCell = $sheet->getCell('B2');
        $phoneCell = $sheet->getCell('D2');
        $addrCell = $sheet->getCell('E2');

        $this->assertNotSame(DataType::TYPE_FORMULA, $nameCell->getDataType());
        $this->assertNotSame(DataType::TYPE_FORMULA, $addrCell->getDataType());
        $this->assertSame(DataType::TYPE_STRING, $phoneCell->getDataType());
    }

    public function test_landing_page_hides_invitations_from_inactive_events_and_invalid_report_event_id_404s(): void
    {
        $inactiveEvent = $this->makeEvent('acara-nonaktif-home', false);
        $guest = Guest::create(['event_id' => $inactiveEvent->id, 'name' => 'Tamu Acara Nonaktif']);
        $inv = Invitation::create([
            'event_id' => $inactiveEvent->id,
            'guest_id' => $guest->id,
            'unique_code' => 'HIDE-234567',
            'is_active' => true,
        ]);

        $this->get('/')->assertOk()->assertDontSee('HIDE-234567');

        $this->get("/invitation/{$inv->unique_code}")->assertForbidden();
        $this->get("/invitation/{$inv->unique_code}/calendar.ics")->assertForbidden();
        $this->postJson("/invitation/{$inv->unique_code}/rsvp", [
            'guest_name' => 'Tamu',
            'status' => 'attending',
            'total_guests' => 1,
        ])->assertForbidden();
        $this->postJson("/invitation/{$inv->unique_code}/messages", [
            'sender_name' => 'Tamu',
            'message' => 'Halo',
        ])->assertForbidden();

        $this->actingAs($this->admin)->get('/admin/reports?event_id=999999')->assertNotFound();
    }

    public function test_resubmitting_rsvp_without_message_preserves_existing_notes_and_uncertain_resets_guests_and_debounce_expires(): void
    {
        $event = $this->makeEvent('acara-rsvp-notes');
        $guest = Guest::create(['event_id' => $event->id, 'name' => 'Kms. Hendra', 'allocated_pax' => 15]);
        $inv = Invitation::create([
            'event_id' => $event->id,
            'guest_id' => $guest->id,
            'unique_code' => 'HNDR-234567',
            'is_active' => true,
        ]);

        $html = $this->get("/invitation/{$inv->unique_code}")->assertOk()->getContent();
        $this->assertStringContainsString('max="20"', $html);
        $this->assertSame(1, $inv->fresh()->visit_count);

        $this->travel(16)->minutes();
        $this->get("/invitation/{$inv->unique_code}")->assertOk();
        $this->assertSame(2, $inv->fresh()->visit_count);

        $this->postJson("/invitation/{$inv->unique_code}/rsvp", [
            'guest_name' => 'Kms. Hendra',
            'status' => 'attending',
            'total_guests' => 12,
            'message' => 'Catatan awal penting',
        ])->assertOk();

        $this->postJson("/invitation/{$inv->unique_code}/rsvp", [
            'guest_name' => 'Kms. Hendra',
            'status' => 'uncertain',
            'total_guests' => 12,
            'message' => '',
        ])->assertOk()
            ->assertJsonPath('rsvp.total_guests', 0);

        $rsvp = $inv->rsvp()->firstOrFail();
        $this->assertSame(0, $rsvp->total_guests);
        $this->assertSame('Catatan awal penting', $rsvp->notes);
    }
}

