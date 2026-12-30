<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Guest;
use App\Models\Invitation;
use App\Models\InvitationTemplate;
use App\Models\User;
use Database\Seeders\TemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Tests\TestCase;

class AdminGuestAndImportTest extends TestCase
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
            'event_name' => 'Pernikahan Palembang',
            'organizer_name' => 'Keluarga Besar Palembang',
            'invitation_title' => 'Undangan Pernikahan',
            'slug' => 'pernikahan-palembang',
            'event_date' => now()->addDays(30),
            'location_name' => 'Griya Agung',
            'location_address' => 'Palembang',
            'is_active' => true,
        ]);
    }

    public function test_creating_guest_automatically_creates_unique_invitation_link_and_supports_update_delete(): void
    {
        $response = $this->actingAs($this->admin)->post('/admin/guests', [
            'event_id' => $this->event->id,
            'name' => 'Kms. Arif Budiman',
            'whatsapp' => '0812-7100-9988',
            'category' => 'VIP',
            'address_or_institution' => 'Pemprov Sumatera Selatan',
            'allocated_pax' => 2,
        ]);

        $response->assertRedirect();

        $guest = Guest::with('invitation')->firstOrFail();
        $this->assertSame('6281271009988', $guest->whatsapp);
        $this->assertNotNull($guest->invitation);
        $this->assertMatchesRegularExpression('/^ARIF-[A-HJ-NP-Z2-9]{6}$/', $guest->invitation->unique_code);
        $this->assertNotEquals((string) $guest->id, $guest->invitation->unique_code);
        $this->assertSame('pending', $guest->invitation->delivery_status);
        $this->assertTrue($guest->invitation->is_active);

        $this->actingAs($this->admin)->put("/admin/guests/{$guest->id}", [
            'event_id' => $this->event->id,
            'name' => 'Kms. Arif Budiman, S.H.',
            'whatsapp' => '6281271009988',
            'category' => 'Keluarga',
            'address_or_institution' => 'Ilir Barat I, Palembang',
            'allocated_pax' => 4,
        ])->assertRedirect();

        $guest->refresh();
        $this->assertSame('Keluarga', $guest->category);
        $this->assertSame(4, $guest->allocated_pax);

        $this->actingAs($this->admin)->delete("/admin/guests/{$guest->id}")->assertRedirect();
        $this->assertDatabaseCount('guests', 0);
        $this->assertDatabaseCount('invitations', 0);
    }

    public function test_admin_can_toggle_active_toggle_sent_bulk_mark_sent_and_regenerate_code(): void
    {
        $g1 = Guest::create(['event_id' => $this->event->id, 'name' => 'Siti Aminah', 'category' => 'VIP']);
        $g2 = Guest::create(['event_id' => $this->event->id, 'name' => 'Budi Santoso', 'category' => 'Umum']);

        $inv1 = Invitation::create([
            'event_id' => $this->event->id,
            'guest_id' => $g1->id,
            'unique_code' => 'SITI-234567',
            'delivery_status' => 'pending',
            'is_active' => true,
        ]);
        $inv2 = Invitation::create([
            'event_id' => $this->event->id,
            'guest_id' => $g2->id,
            'unique_code' => 'BUDI-234567',
            'delivery_status' => 'pending',
            'is_active' => true,
        ]);

        $this->actingAs($this->admin)->patch("/admin/invitations/{$inv1->id}/toggle-active")->assertRedirect();
        $this->assertFalse($inv1->fresh()->is_active);

        $this->actingAs($this->admin)->patch("/admin/invitations/{$inv1->id}/toggle-sent")->assertRedirect();
        $this->assertSame('sent', $inv1->fresh()->delivery_status);
        $this->assertNotNull($inv1->fresh()->sent_at);

        $this->actingAs($this->admin)->patch("/admin/invitations/{$inv1->id}/regenerate-code")->assertRedirect();
        $this->assertNotSame('SITI-234567', $inv1->fresh()->unique_code);

        $this->actingAs($this->admin)->post('/admin/invitations/bulk-mark-sent', [
            'invitation_ids' => [$inv2->id],
        ])->assertRedirect();
        $this->assertSame('sent', $inv2->fresh()->delivery_status);
    }

    public function test_excel_import_creates_guests_skips_blank_rows_and_normalizes_whatsapp(): void
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->fromArray([
            ['Nama Penerima', 'Nomor WhatsApp', 'Kategori', 'Alamat / Instansi', 'Kuota Tamu'],
            ['Nyimas Fatimah', '0812-3456-7890', 'Keluarga', 'Seberang Ulu, Palembang', 3],
            ['Raden Muhammad Iqbal', '+62 813 9988 7766', 'VIP', 'Bank Sumsel Babel', 2],
            ['', '', '', '', ''],
            ['   ', null, null, null, null],
        ]);

        $tmpFile = tempnam(sys_get_temp_dir(), 'guests_') . '.xlsx';
        (new Xlsx($spreadsheet))->save($tmpFile);

        $uploaded = new UploadedFile(
            $tmpFile,
            'daftar-tamu.xlsx',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            null,
            true
        );

        $response = $this->actingAs($this->admin)
            ->post("/admin/events/{$this->event->id}/guests/import", [
                'file' => $uploaded,
            ]);

        @unlink($tmpFile);

        $response->assertRedirect();
        $this->assertDatabaseCount('guests', 2);
        $this->assertDatabaseCount('invitations', 2);

        $fatimah = Guest::with('invitation')->where('name', 'Nyimas Fatimah')->firstOrFail();
        $this->assertSame('6281234567890', $fatimah->whatsapp);
        $this->assertSame('Keluarga', $fatimah->category);
        $this->assertSame(3, $fatimah->allocated_pax);
        $this->assertNotNull($fatimah->invitation->unique_code);
    }

    public function test_non_spreadsheet_upload_is_rejected_cleanly(): void
    {
        $badFile = UploadedFile::fake()->create('malicious.exe', 12, 'application/x-msdownload');

        $response = $this->actingAs($this->admin)
            ->from("/admin/events/{$this->event->id}")
            ->post("/admin/events/{$this->event->id}/guests/import", [
                'file' => $badFile,
            ]);

        $response->assertRedirect("/admin/events/{$this->event->id}")
            ->assertSessionHasErrors('file');

        $this->assertDatabaseCount('guests', 0);
    }

    public function test_guest_export_and_template_download_stream_valid_xlsx_with_personal_links(): void
    {
        $guest = Guest::create(['event_id' => $this->event->id, 'name' => 'Drs. H. Zulkifli', 'category' => 'Instansi']);
        $inv = Invitation::create([
            'event_id' => $this->event->id,
            'guest_id' => $guest->id,
            'unique_code' => 'ZULK-987654',
            'delivery_status' => 'pending',
            'is_active' => true,
        ]);

        $templateResp = $this->actingAs($this->admin)->get('/admin/guests/template-excel');
        $templateResp->assertOk();

        $exportResp = $this->actingAs($this->admin)->get("/admin/events/{$this->event->id}/guests/export");
        $exportResp->assertOk();

        $content = $exportResp->streamedContent();
        $tmpOut = tempnam(sys_get_temp_dir(), 'export_') . '.xlsx';
        file_put_contents($tmpOut, $content);

        $loaded = IOFactory::load($tmpOut);
        @unlink($tmpOut);

        $rows = $loaded->getActiveSheet()->toArray();
        $flat = json_encode($rows, JSON_UNESCAPED_SLASHES);
        $this->assertStringContainsString('ZULK-987654', $flat);
        $this->assertStringContainsString('/invitation/ZULK-987654', $flat);
    }
}
