<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        RateLimiter::clear('admin@kampus.test|127.0.0.1');
    }

    public function test_login_page_can_be_rendered_for_guests(): void
    {
        $response = $this->get(route('login'));

        $response->assertOk();
        $response->assertViewIs('auth.login');
        $response->assertSee('Masuk ke ruang petugas');
    }

    public function test_authenticated_user_is_redirected_away_from_login_page(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('login'));

        $response->assertRedirect(route('dashboard'));
    }

    public function test_staff_can_login_with_valid_credentials_and_regenerates_session(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@kampus.test',
            'password' => 'password',
        ]);

        $this->get(route('login'));
        $previousSessionId = session()->getId();

        $response = $this->post(route('login.store'), [
            'email' => 'admin@kampus.test',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($previousSessionId, session()->getId());
    }

    public function test_staff_can_login_with_remember_option(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@kampus.test',
            'password' => 'password',
            'remember_token' => null,
        ]);

        $response = $this->post(route('login.store'), [
            'email' => 'admin@kampus.test',
            'password' => 'password',
            'remember' => '1',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);

        $user->refresh();
        $this->assertNotNull($user->remember_token);
    }

    public function test_login_validation_returns_indonesian_errors_for_empty_payload(): void
    {
        $response = $this->from(route('login'))->post(route('login.store'), []);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors([
            'email' => 'Alamat email wajib diisi.',
            'password' => 'Kata sandi wajib diisi.',
        ]);
        $this->assertGuest();
    }

    public function test_staff_cannot_login_with_invalid_credentials(): void
    {
        User::factory()->create([
            'email' => 'admin@kampus.test',
            'password' => 'password',
        ]);

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'admin@kampus.test',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors([
            'email' => 'Email atau kata sandi tidak sesuai.',
        ]);
        $this->assertGuest();
    }

    public function test_login_is_rate_limited_after_five_failed_attempts(): void
    {
        Event::fake([Lockout::class]);

        User::factory()->create([
            'email' => 'admin@kampus.test',
            'password' => 'password',
        ]);

        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->from(route('login'))->post(route('login.store'), [
                'email' => 'admin@kampus.test',
                'password' => 'wrong-password',
            ]);
        }

        $response = $this->from(route('login'))->post(route('login.store'), [
            'email' => 'admin@kampus.test',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors('email');
        $this->assertStringContainsString(
            'Terlalu banyak percobaan login.',
            session('errors')->first('email'),
        );
        $this->assertGuest();
        Event::assertDispatched(Lockout::class);
    }

    public function test_unauthenticated_users_are_redirected_to_login(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
        $this->post(route('logout'))->assertRedirect(route('login'));
    }

    public function test_authenticated_staff_can_logout_and_invalidates_session_and_csrf_token(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('dashboard'))->assertOk();
        $previousSessionId = session()->getId();
        $previousToken = session()->token();

        $response = $this->post(route('logout'));

        $response->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertNotSame($previousSessionId, session()->getId());
        $this->assertNotSame($previousToken, session()->token());
    }
}
