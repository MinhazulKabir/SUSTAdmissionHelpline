<?php

declare(strict_types=1);

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AuthenticationAndAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_from_admin_routes(): void
    {
        $this->get('/admin')->assertRedirect('/login');
        $this->get('/admin/associations')->assertRedirect('/login');
        $this->get('/change-password')->assertRedirect('/login');
    }

    public function test_non_admin_user_receives_forbidden_on_admin_panel(): void
    {
        $member = User::factory()->create();

        $this->actingAs($member)
            ->get('/admin')
            ->assertForbidden();

        $this->actingAs($member)
            ->get('/admin/users')
            ->assertForbidden();
    }

    public function test_admin_can_sign_in_change_password_and_logout(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@sust.test',
            'password' => 'secret123',
        ]);

        $this->get('/login')->assertOk();

        $this->post('/login', [
            'email' => 'admin@sust.test',
            'password' => 'secret123',
        ])->assertRedirect('/admin');

        $this->assertAuthenticatedAs($admin);

        $this->get('/change-password')->assertOk();

        $this->patch('/change-password', [
            'current_password' => 'secret123',
            'password' => 'newsecret123',
            'password_confirmation' => 'newsecret123',
        ])->assertRedirect('/change-password');

        $this->assertTrue(Hash::check('newsecret123', $admin->fresh()->password));

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_password_reset_pages_and_reset_token_flow_work(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'reset@sust.test',
            'password' => 'old-password',
        ]);

        $this->get('/forgot-password')->assertOk();
        $this->post('/forgot-password', ['email' => 'reset@sust.test'])->assertSessionHas('status');

        $token = Password::createToken($admin);

        $this->get("/reset-password/{$token}?email=reset@sust.test")->assertOk();

        $this->post('/reset-password', [
            'token' => $token,
            'email' => 'reset@sust.test',
            'password' => 'reset-password-123',
            'password_confirmation' => 'reset-password-123',
        ])->assertRedirect('/login');

        $this->assertTrue(Hash::check('reset-password-123', $admin->fresh()->password));
    }

    public function test_login_is_rate_limited_after_repeated_failures(): void
    {
        User::factory()->admin()->create([
            'email' => 'locked@sust.test',
            'password' => 'correct-pass',
        ]);

        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', [
                'email' => 'locked@sust.test',
                'password' => 'wrong-pass',
            ])->assertSessionHasErrors('email');
        }

        $response = $this->post('/login', [
            'email' => 'locked@sust.test',
            'password' => 'correct-pass',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }
}
