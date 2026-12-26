<?php

namespace Tests\Feature\OAuth;

use App\Models\OAuthClient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class AuthorizeFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function createClient(array $overrides = []): OAuthClient
    {
        $redirect = $overrides['redirect'] ?? 'https://app.sahaja-ai.my.id/callback';

        return OAuthClient::create(array_merge([
            'name' => 'Test App',
            'secret' => Str::random(64),
            'redirect' => $redirect,
            'redirect_uris' => [$redirect],
            'scopes' => ['openid', 'profile', 'email'],
            'personal_access_client' => false,
            'password_client' => false,
            'revoked' => false,
            'is_first_party' => false,
            'is_active' => true,
        ], $overrides));
    }

    public function test_first_party_client_auto_approves_and_redirects_with_code(): void
    {
        $user = User::factory()->create();
        $client = $this->createClient([
            'name' => 'SAHAJA AI',
            'is_first_party' => true,
        ]);

        $verifier = Str::random(64);
        $challenge = rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '=');

        $query = http_build_query([
            'client_id' => $client->id,
            'redirect_uri' => 'https://app.sahaja-ai.my.id/callback',
            'response_type' => 'code',
            'scope' => 'openid profile email',
            'state' => 'state-12345',
            'code_challenge' => $challenge,
            'code_challenge_method' => 'S256',
            'account_confirmed' => 1,
        ]);

        $response = $this->actingAs($user)->get("/oauth/authorize?{$query}");

        $response->assertRedirect();
        $location = (string) $response->headers->get('Location');
        $this->assertStringStartsWith('https://app.sahaja-ai.my.id/callback?', $location);
        $this->assertStringContainsString('code=', $location);
        $this->assertStringContainsString('state=state-12345', $location);
    }

    public function test_third_party_client_shows_consent_screen(): void
    {
        $user = User::factory()->create();
        $client = $this->createClient([
            'name' => 'External App',
            'is_first_party' => false,
        ]);

        $query = http_build_query([
            'client_id' => $client->id,
            'redirect_uri' => 'https://app.sahaja-ai.my.id/callback',
            'response_type' => 'code',
            'scope' => 'openid email',
            'state' => 'state-ext',
            'account_confirmed' => 1,
        ]);

        $response = $this->actingAs($user)->get("/oauth/authorize?{$query}");

        $response->assertOk();
        $response->assertSee('External App');
        $response->assertSee('Izinkan');
    }

    public function test_mismatched_redirect_uri_is_rejected(): void
    {
        $user = User::factory()->create();
        $client = $this->createClient(['is_first_party' => true]);

        $query = http_build_query([
            'client_id' => $client->id,
            'redirect_uri' => 'https://evil.example.com/callback',
            'response_type' => 'code',
            'scope' => 'openid',
            'state' => 'state-bad',
        ]);

        $response = $this->actingAs($user)->get("/oauth/authorize?{$query}");

        $response->assertForbidden();
    }

    public function test_inactive_client_is_rejected(): void
    {
        $user = User::factory()->create();
        $client = $this->createClient(['is_active' => false]);

        $query = http_build_query([
            'client_id' => $client->id,
            'redirect_uri' => 'https://app.sahaja-ai.my.id/callback',
            'response_type' => 'code',
            'scope' => 'openid',
            'state' => 'state-inactive',
        ]);

        $response = $this->actingAs($user)->get("/oauth/authorize?{$query}");

        $response->assertForbidden();
    }

    public function test_scope_outside_allowlist_returns_400(): void
    {
        $user = User::factory()->create();
        $client = $this->createClient([
            'scopes' => ['openid'],
            'is_first_party' => true,
        ]);

        $query = http_build_query([
            'client_id' => $client->id,
            'redirect_uri' => 'https://app.sahaja-ai.my.id/callback',
            'response_type' => 'code',
            'scope' => 'openid admin_all',
            'state' => 'state-scope',
        ]);

        $response = $this->actingAs($user)->get("/oauth/authorize?{$query}");

        $response->assertStatus(400);
        $response->assertJson(['error' => 'invalid_scope']);
    }
}

