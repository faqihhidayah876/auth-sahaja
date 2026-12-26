<?php

namespace Tests\Feature\OAuth;

use App\Models\OAuthClient;
use App\Models\User;
use App\Services\KnownAccountsCookie;
use Illuminate\Cookie\CookieValuePrefix;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Str;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class AccountChooserTest extends TestCase
{
    use RefreshDatabase;

    protected function createTempMailClient(): OAuthClient
    {
        $redirect = 'https://tempmail.sahaja-ai.my.id/auth/sahaja-id/callback';

        return OAuthClient::create([
            'name' => 'SAHAJA Mail',
            'secret' => Str::random(64),
            'redirect' => $redirect,
            'redirect_uris' => [$redirect],
            'scopes' => ['openid', 'profile', 'email'],
            'personal_access_client' => false,
            'password_client' => false,
            'revoked' => false,
            'is_first_party' => true,
            'is_active' => true,
        ]);
    }

    public function test_guest_authorize_redirects_to_login_with_return_to_and_origin(): void
    {
        $client = $this->createTempMailClient();

        $query = http_build_query([
            'client_id' => $client->id,
            'redirect_uri' => 'https://tempmail.sahaja-ai.my.id/auth/sahaja-id/callback',
            'response_type' => 'code',
            'scope' => 'openid profile email',
            'state' => 'guest-state-1',
        ]);

        $response = $this->get("/oauth/authorize?{$query}");

        $response->assertRedirect();
        $location = (string) $response->headers->get('Location');
        $this->assertStringContainsString('/login?', $location);
        $this->assertStringContainsString('return_to=', $location);
        $this->assertStringContainsString(urlencode('https://tempmail.sahaja-ai.my.id'), $location);
    }

    public function test_authenticated_authorize_without_account_confirmed_redirects_to_chooser(): void
    {
        $user = User::factory()->create();
        $client = $this->createTempMailClient();

        $query = http_build_query([
            'client_id' => $client->id,
            'redirect_uri' => 'https://tempmail.sahaja-ai.my.id/auth/sahaja-id/callback',
            'response_type' => 'code',
            'scope' => 'openid profile email',
            'state' => 'auth-state-1',
        ]);

        $response = $this->actingAs($user)->get("/oauth/authorize?{$query}");

        $response->assertRedirect();
        $location = (string) $response->headers->get('Location');
        $this->assertStringContainsString('/oauth/account-chooser?', $location);
        $this->assertStringNotContainsString('code=', $location);
    }

    public function test_authenticated_authorize_with_account_confirmed_proceeds_to_passport(): void
    {
        $user = User::factory()->create();
        $client = $this->createTempMailClient();

        $query = http_build_query([
            'client_id' => $client->id,
            'redirect_uri' => 'https://tempmail.sahaja-ai.my.id/auth/sahaja-id/callback',
            'response_type' => 'code',
            'scope' => 'openid profile email',
            'state' => 'confirmed-state',
            'account_confirmed' => 1,
        ]);

        $response = $this->actingAs($user)->get("/oauth/authorize?{$query}");

        $response->assertRedirect();
        $location = (string) $response->headers->get('Location');
        $this->assertStringStartsWith('https://tempmail.sahaja-ai.my.id/auth/sahaja-id/callback?', $location);
        $this->assertStringContainsString('code=', $location);
        $this->assertStringContainsString('state=confirmed-state', $location);
    }

    public function test_account_chooser_shows_active_user_known_accounts_and_origin_back_url(): void
    {
        $activeUser = User::factory()->create([
            'name' => 'Faqih Utama',
            'username' => 'faqihutama',
            'sahaja_email' => 'faqihutama@sahaja-ai.my.id',
            'email' => 'utama@gmail.com',
        ]);

        $client = $this->createTempMailClient();

        $knownCookie = json_encode([
            [
                'id' => 999,
                'name' => 'Akun Kedua',
                'email' => 'kedua@gmail.com',
                'username' => 'akunkedua',
                'sahaja_email' => 'akunkedua@sahaja-ai.my.id',
                'avatar' => null,
                'last_login_at' => now()->subHour()->toIso8601String(),
            ],
        ]);

        $query = http_build_query([
            'client_id' => $client->id,
            'redirect_uri' => 'https://tempmail.sahaja-ai.my.id/auth/sahaja-id/callback',
            'response_type' => 'code',
            'scope' => 'openid profile email',
            'state' => 'chooser-state',
            'origin' => 'https://tempmail.sahaja-ai.my.id',
        ]);

        $response = $this->actingAs($activeUser)
            ->withCookie(KnownAccountsCookie::COOKIE_NAME, $knownCookie)
            ->get("/oauth/account-chooser?{$query}");

        $response->assertOk();
        $response->assertSee('Pilih akun');
        $response->assertSee('SAHAJA Mail');
        $response->assertSee('Faqih Utama');
        $response->assertSee('faqihutama@sahaja-ai.my.id');
        $response->assertSee('Akun Kedua');
        $response->assertSee('Gunakan akun lain');
        $response->assertSee('href="https://tempmail.sahaja-ai.my.id"', false);
    }

    public function test_switch_route_logs_out_redirects_to_google_and_callback_returns_to_authorize(): void
    {
        $user1 = User::factory()->create();
        $user2 = User::factory()->create([
            'google_id' => 'google-switch-2',
            'email' => 'user2@gmail.com',
            'username' => 'userkedua',
            'sahaja_email' => 'userkedua@sahaja-ai.my.id',
        ]);

        $client = $this->createTempMailClient();
        $authorizeUrl = url('/oauth/authorize?'.http_build_query([
            'client_id' => $client->id,
            'redirect_uri' => 'https://tempmail.sahaja-ai.my.id/auth/sahaja-id/callback',
            'response_type' => 'code',
            'scope' => 'openid email',
            'state' => 'switch-state',
        ]));

        // Mock Socialite redirect on /auth/google/switch
        $redirectProvider = Mockery::mock(Provider::class);
        $redirectProvider->shouldReceive('scopes')->once()->andReturnSelf();
        $redirectProvider->shouldReceive('with')->with(['prompt' => 'select_account', 'login_hint' => 'user2@gmail.com'])->once()->andReturnSelf();
        $redirectProvider->shouldReceive('redirect')->once()->andReturn(redirect('https://accounts.google.com/o/oauth2/auth'));
        Socialite::shouldReceive('driver')->with('google')->once()->andReturn($redirectProvider);

        $switchResponse = $this->actingAs($user1)->get('/auth/google/switch?'.http_build_query([
            'email' => 'user2@gmail.com',
            'return_to' => $authorizeUrl,
            'origin' => 'https://tempmail.sahaja-ai.my.id',
        ]));

        $switchResponse->assertRedirect('https://accounts.google.com/o/oauth2/auth');
        $this->assertGuest();

        // Now mock Google callback returning user2
        $socialiteUser = new SocialiteUser;
        $socialiteUser->id = 'google-switch-2';
        $socialiteUser->name = $user2->name;
        $socialiteUser->email = 'user2@gmail.com';
        $socialiteUser->avatar = 'https://lh3.googleusercontent.com/u2.jpg';

        $callbackProvider = Mockery::mock(Provider::class);
        $callbackProvider->shouldReceive('user')->once()->andReturn($socialiteUser);
        Socialite::shouldReceive('driver')->with('google')->once()->andReturn($callbackProvider);

        $callbackResponse = $this->get('/auth/google/callback');

        $callbackResponse->assertRedirect();
        $location = (string) $callbackResponse->headers->get('Location');
        $this->assertStringContainsString('/oauth/authorize?', $location);
        $this->assertStringContainsString('account_confirmed=1', $location);
        $this->assertAuthenticatedAs($user2);
    }

    public function test_google_callback_sets_known_accounts_cookie_capped_at_5_without_tokens(): void
    {
        $existing = [];
        for ($i = 1; $i <= 5; $i++) {
            $existing[] = [
                'id' => 100 + $i,
                'name' => "User {$i}",
                'email' => "user{$i}@gmail.com",
                'username' => "user{$i}",
                'sahaja_email' => "user{$i}@sahaja-ai.my.id",
                'avatar' => null,
                'last_login_at' => now()->subDays($i)->toIso8601String(),
            ];
        }

        $socialiteUser = new SocialiteUser;
        $socialiteUser->id = 'google-6th';
        $socialiteUser->name = 'User Keenam';
        $socialiteUser->email = 'user6@gmail.com';
        $socialiteUser->avatar = 'https://lh3.googleusercontent.com/u6.jpg';

        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->once()->andReturn($socialiteUser);
        Socialite::shouldReceive('driver')->with('google')->once()->andReturn($provider);

        $response = $this->withCookie(KnownAccountsCookie::COOKIE_NAME, json_encode($existing))
            ->get('/auth/google/callback');

        $response->assertCookie(KnownAccountsCookie::COOKIE_NAME);

        $cookie = collect($response->headers->getCookies())
            ->first(fn ($c) => $c->getName() === KnownAccountsCookie::COOKIE_NAME);

        $this->assertNotNull($cookie);
        $this->assertTrue($cookie->isHttpOnly());

        $rawValue = CookieValuePrefix::remove(Crypt::decryptString((string) $cookie->getValue()));
        $decoded = json_decode($rawValue, true);
        $this->assertIsArray($decoded);
        $this->assertCount(5, $decoded);
        $this->assertSame('user6@gmail.com', $decoded[0]['email']);
        $this->assertArrayNotHasKey('token', $decoded[0]);
        $this->assertArrayNotHasKey('secret', $decoded[0]);
    }

    public function test_login_page_defaults_to_light_mode_and_uses_client_origin_for_back_url(): void
    {
        $client = $this->createTempMailClient();
        $returnTo = url('/oauth/authorize?'.http_build_query([
            'client_id' => $client->id,
            'redirect_uri' => 'https://tempmail.sahaja-ai.my.id/auth/sahaja-id/callback',
            'response_type' => 'code',
            'scope' => 'openid',
            'state' => 's1',
        ]));

        $response = $this->get('/login?'.http_build_query([
            'return_to' => $returnTo,
            'origin' => 'https://tempmail.sahaja-ai.my.id',
        ]));

        $response->assertOk();
        $response->assertSee('SAHAJA Mail');
        $response->assertSee('Lanjutkan dengan Google');
        $response->assertSee('href="https://tempmail.sahaja-ai.my.id"', false);
        // Ensure html tag does not hardcode dark mode and script only adds dark when localStorage === 'true'
        $response->assertDontSee('<html lang="id" class="dark', false);
        $response->assertSee("localStorage.getItem('sahaja_id_dark') === 'true'", false);
    }
}
