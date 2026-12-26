<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class GoogleLoginTest extends TestCase
{
    use RefreshDatabase;

    protected function mockGoogleUser(array $attributes): void
    {
        $socialiteUser = new SocialiteUser;
        $socialiteUser->id = $attributes['id'] ?? 'google-12345';
        $socialiteUser->name = $attributes['name'] ?? 'Budi Santoso';
        $socialiteUser->email = $attributes['email'] ?? 'budi@gmail.com';
        $socialiteUser->avatar = $attributes['avatar'] ?? 'https://lh3.googleusercontent.com/avatar.jpg';

        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->once()->andReturn($socialiteUser);

        Socialite::shouldReceive('driver')->with('google')->once()->andReturn($provider);
    }

    public function test_google_callback_creates_new_user_and_redirects_to_onboarding(): void
    {
        $this->mockGoogleUser([
            'id' => 'google-999',
            'name' => 'Faqih Hidayah',
            'email' => 'faqih.test@gmail.com',
        ]);

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('onboarding.username'));
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'google_id' => 'google-999',
            'email' => 'faqih.test@gmail.com',
            'username' => null,
            'email_verified' => true,
            'is_active' => true,
        ]);
    }

    public function test_google_callback_error_redirects_to_login_with_flash_error(): void
    {
        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->once()->andThrow(new RuntimeException('Invalid state'));

        Socialite::shouldReceive('driver')->with('google')->once()->andReturn($provider);

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_existing_user_with_same_google_id_logs_in_without_duplicate(): void
    {
        $existing = User::factory()->create([
            'google_id' => 'google-existing-1',
            'email' => 'existing@gmail.com',
            'username' => 'existinguser',
            'sahaja_email' => 'existinguser@sahaja-ai.my.id',
        ]);

        $this->mockGoogleUser([
            'id' => 'google-existing-1',
            'name' => 'Existing User',
            'email' => 'existing@gmail.com',
            'avatar' => 'https://lh3.googleusercontent.com/new-avatar.jpg',
        ]);

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($existing);
        $this->assertSame(1, User::where('google_id', 'google-existing-1')->count());
        $this->assertSame('https://lh3.googleusercontent.com/new-avatar.jpg', $existing->fresh()->avatar);
    }

    public function test_inactive_user_cannot_login_via_google(): void
    {
        User::factory()->inactive()->create([
            'google_id' => 'google-banned',
            'email' => 'banned@gmail.com',
        ]);

        $this->mockGoogleUser([
            'id' => 'google-banned',
            'email' => 'banned@gmail.com',
        ]);

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error');
        $this->assertGuest();
    }
}

