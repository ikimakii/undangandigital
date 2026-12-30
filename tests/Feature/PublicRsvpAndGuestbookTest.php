<?php

namespace Tests\Feature;

use App\Models\Event;
use App\Models\Guest;
use App\Models\GuestMessage;
use App\Models\Invitation;
use App\Models\InvitationTemplate;
use App\Models\Rsvp;
use App\Models\User;
use Database\Seeders\TemplateSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicRsvpAndGuestbookTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private Event $event;

    private Invitation $invitation;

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
            'event_name' => 'Resepsi Agung Palembang',
            'organizer_name' => 'Keluarga Besar Palembang',
            'invitation_title' => 'Undangan Pernikahan',
            'slug' => 'resepsi-agung-palembang',
            'event_date' => now()->addDays(21),
            'location_name' => 'Griya Agung',
            'location_address' => 'Palembang',
            'is_active' => true,
        ]);

        $guest = Guest::create([
            'event_id' => $this->event->id,
            'name' => 'Kms. Arif Budiman',
            'category' => 'VIP',
            'allocated_pax' => 4,
        ]);

        $this->invitation = Invitation::create([
            'event_id' => $this->event->id,
            'guest_id' => $guest->id,
            'unique_code' => 'ARIF-234567',
            'delivery_status' => 'sent',
            'is_active' => true,
        ]);
    }

    public function test_attending_rsvp_stores_guest_count_and_optional_guestbook_message(): void
    {
        $response = $this->postJson("/invitation/{$this->invitation->unique_code}/rsvp", [
            'guest_name' => 'Kms. Arif Budiman & Istri',
            'status' => 'attending',
            'total_guests' => 3,
            'message' => 'Selamat menempuh hidup baru, semoga berkah selalu!',
        ]);

        $response->assertOk()
            ->assertJsonPath('ok', true)
            ->assertJsonPath('rsvp.status', 'attending')
            ->assertJsonPath('rsvp.total_guests', 3);

        $this->assertDatabaseHas('rsvps', [
            'invitation_id' => $this->invitation->id,
            'status' => 'attending',
            'total_guests' => 3,
        ]);

        $this->assertDatabaseHas('guest_messages', [
            'invitation_id' => $this->invitation->id,
            'sender_name' => 'Kms. Arif Budiman & Istri',
            'message' => 'Selamat menempuh hidup baru, semoga berkah selalu!',
        ]);
    }

    public function test_resubmitting_rsvp_as_not_attending_updates_in_place_and_resets_total_guests_to_zero(): void
    {
        Rsvp::create([
            'event_id' => $this->event->id,
            'invitation_id' => $this->invitation->id,
            'guest_name' => 'Kms. Arif Budiman',
            'status' => 'attending',
            'total_guests' => 3,
            'confirmed_at' => now()->subHour(),
        ]);

        $response = $this->postJson("/invitation/{$this->invitation->unique_code}/rsvp", [
            'guest_name' => 'Kms. Arif Budiman',
            'status' => 'not_attending',
            'total_guests' => 4,
        ]);

        $response->assertOk()
            ->assertJsonPath('rsvp.status', 'not_attending')
            ->assertJsonPath('rsvp.total_guests', 0);

        $this->assertDatabaseCount('rsvps', 1);
        $this->assertSame(0, $this->invitation->rsvp()->firstOrFail()->total_guests);
    }

    public function test_submitting_rsvp_or_message_to_deactivated_invitation_returns_403(): void
    {
        $this->invitation->update(['is_active' => false]);

        $this->postJson("/invitation/{$this->invitation->unique_code}/rsvp", [
            'guest_name' => 'Kms. Arif',
            'status' => 'attending',
            'total_guests' => 2,
        ])->assertForbidden();

        $this->postJson("/invitation/{$this->invitation->unique_code}/messages", [
            'sender_name' => 'Kms. Arif',
            'message' => 'Halo',
        ])->assertForbidden();

        $this->assertDatabaseCount('rsvps', 0);
        $this->assertDatabaseCount('guest_messages', 0);
    }

    public function test_spoofed_invitation_id_cannot_overwrite_another_invitation_and_admin_can_moderate_messages(): void
    {
        $otherGuest = Guest::create(['event_id' => $this->event->id, 'name' => 'Nyimas Siti']);
        $otherInv = Invitation::create([
            'event_id' => $this->event->id,
            'guest_id' => $otherGuest->id,
            'unique_code' => 'SITI-89ABCD',
            'is_active' => true,
        ]);

        $this->postJson("/invitation/{$this->invitation->unique_code}/rsvp", [
            'invitation_id' => $otherInv->id,
            'event_id' => 99999,
            'guest_name' => 'Kms. Arif',
            'status' => 'uncertain',
            'total_guests' => 5,
        ])->assertOk();

        $this->assertNull($otherInv->fresh()->rsvp);
        $this->assertNotNull($this->invitation->fresh()->rsvp);
        $this->assertSame(0, $this->invitation->fresh()->rsvp->total_guests);

        $msgResp = $this->postJson("/invitation/{$this->invitation->unique_code}/messages", [
            'sender_name' => 'Kms. Arif',
            'message' => 'Semoga acaranya lancar jaya!',
        ]);
        $msgResp->assertOk()->assertJsonPath('ok', true);

        $msg = GuestMessage::firstOrFail();
        $this->actingAs($this->admin)->patch("/admin/messages/{$msg->id}/toggle")->assertRedirect();
        $this->assertFalse($msg->fresh()->is_visible);

        $this->actingAs($this->admin)->delete("/admin/messages/{$msg->id}")->assertRedirect();
        $this->assertDatabaseCount('guest_messages', 0);
    }

    public function test_xss_payload_in_guestbook_is_safely_escaped_in_admin_and_public_views(): void
    {
        $xss = "<script>alert('xss-palembang')</script>";

        $this->postJson("/invitation/{$this->invitation->unique_code}/messages", [
            'sender_name' => 'Penguji',
            'message' => $xss,
        ])->assertOk();

        $adminHtml = $this->actingAs($this->admin)
            ->get(route('admin.events.show', $this->event))
            ->assertOk()
            ->getContent();

        $this->assertStringNotContainsString($xss, $adminHtml);

        $publicHtml = $this->get("/invitation/{$this->invitation->unique_code}")
            ->assertOk()
            ->getContent();

        $this->assertStringNotContainsString($xss, $publicHtml);
    }
}

