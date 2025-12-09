<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function login_page_can_be_rendered(): void
    {
        $response = $this->get('/admin/login');

        $response->assertStatus(200);
    }

    #[Test]
    public function user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'password' => Hash::make('password123'),
        ]);

        $response = $this->post('/admin/login', [
            'email' => $user->email,
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect('/admin');
    }

    #[Test]
    public function user_cannot_login_with_invalid_credentials(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/admin/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors(['email']);
    }

    #[Test]
    public function registration_page_can_be_rendered(): void
    {
        $response = $this->get('/admin/register');

        $response->assertStatus(200);
    }

    #[Test]
    public function user_can_register_with_valid_data(): void
    {
        $response = $this->post('/admin/register', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertDatabaseHas('users', [
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect('/admin');
    }

    #[Test]
    public function user_cannot_register_with_invalid_data(): void
    {
        $response = $this->post('/admin/register', [
            'name' => '',
            'email' => 'invalid-email',
            'password' => '123',
            'password_confirmation' => '456',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'password']);
        $this->assertGuest();
    }

    #[Test]
    public function user_cannot_register_with_existing_email(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);

        $response = $this->post('/admin/register', [
            'name' => 'John Doe',
            'email' => 'existing@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    #[Test]
    public function password_reset_request_page_can_be_rendered(): void
    {
        $response = $this->get('/admin/password-reset/request');

        $response->assertStatus(200);
    }

    #[Test]
    public function password_reset_link_can_be_requested_with_valid_email(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $response = $this->post('/admin/password-reset/request', [
            'email' => $user->email,
        ]);

        Notification::assertSentTo($user, ResetPassword::class);
        $response->assertRedirect('/admin/login');
        $response->assertSessionHas('status');
    }

    #[Test]
    public function password_reset_link_cannot_be_requested_with_invalid_email(): void
    {
        Notification::fake();

        $response = $this->post('/admin/password-reset/request', [
            'email' => 'nonexistent@example.com',
        ]);

        Notification::assertNothingSent();
        $response->assertSessionHasErrors(['email']);
    }

    #[Test]
    public function password_reset_page_can_be_rendered_with_valid_token(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/admin/password-reset/request', [
            'email' => $user->email,
        ]);

        $notification = Notification::sent($user, ResetPassword::class)->first();
        $token = $notification->token;

        $response = $this->get("/admin/password-reset/reset?token={$token}");

        $response->assertStatus(200);
    }

    #[Test]
    public function password_can_be_reset_with_valid_token(): void
    {
        Notification::fake();

        $user = User::factory()->create();

        $this->post('/admin/password-reset/request', [
            'email' => $user->email,
        ]);

        $notification = Notification::sent($user, ResetPassword::class)->first();
        $token = $notification->token;

        $response = $this->post('/admin/password-reset/reset', [
            'email' => $user->email,
            'password' => 'new-password123',
            'password_confirmation' => 'new-password123',
            'token' => $token,
        ]);

        $this->assertTrue(Hash::check('new-password123', $user->fresh()->password));
        $response->assertRedirect('/admin/login');
        $response->assertSessionHas('status');
    }

    #[Test]
    public function password_cannot_be_reset_with_invalid_token(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/admin/password-reset/reset', [
            'email' => $user->email,
            'password' => 'new-password123',
            'password_confirmation' => 'new-password123',
            'token' => 'invalid-token',
        ]);

        $response->assertSessionHasErrors(['email']);
        $this->assertFalse(Hash::check('new-password123', $user->fresh()->password));
    }

    #[Test]
    public function user_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->post('/admin/logout');

        $this->assertGuest();
        $response->assertRedirect('/admin/login');
    }

    #[Test]
    public function authenticated_user_cannot_access_login_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get('/admin/login');

        $response->assertRedirect('/admin');
    }

    #[Test]
    public function authenticated_user_cannot_access_registration_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get('/admin/register');

        $response->assertRedirect('/admin');
    }

    #[Test]
    public function authenticated_user_cannot_access_password_reset_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->get('/admin/password-reset/request');

        $response->assertRedirect('/admin');
    }
}
