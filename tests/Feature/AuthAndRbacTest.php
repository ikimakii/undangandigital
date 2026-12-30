<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\InvitationCodeGenerator;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAndRbacTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_admin_dashboard(): void
    {
        $this->get('/admin/dashboard')->assertRedirect('/login');
    }

    public function test_non_admin_user_receives_403_on_admin_routes(): void
    {
        $user = User::factory()->create(['role' => 'viewer']);

        $this->actingAs($user)
            ->get('/admin/dashboard')
            ->assertForbidden();
    }

    public function test_admin_can_login_and_logout(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@palembang.id',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $this->post('/login', [
            'email' => 'admin@palembang.id',
            'password' => 'password123',
        ])->assertRedirect('/admin/dashboard');

        $this->assertAuthenticatedAs($admin);

        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_invalid_credentials_do_not_authenticate_user(): void
    {
        User::factory()->create([
            'email' => 'admin@palembang.id',
            'password' => 'password123',
            'role' => 'admin',
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'admin@palembang.id',
            'password' => 'wrong-password',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_invitation_code_generator_produces_unique_non_ambiguous_codes(): void
    {
        $generator = app(InvitationCodeGenerator::class);

        $code1 = $generator->generate('Arif Budiman');
        $code2 = $generator->generate('Arif Budiman');

        $this->assertMatchesRegularExpression('/^ARIF-[A-HJ-NP-Z2-9]{6}$/', $code1);
        $this->assertMatchesRegularExpression('/^ARIF-[A-HJ-NP-Z2-9]{6}$/', $code2);
        $this->assertNotSame($code1, $code2);
    }
}
