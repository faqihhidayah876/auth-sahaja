<?php

namespace Tests\Feature\OAuth;

use App\Models\OAuthClient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Laravel\Passport\Token;
use Tests\TestCase;

class TokenFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function authorizeAndGetCode(User $user, OAuthClient $client, string $verifier): string
    {
        $challenge = rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '=');

        $query = http_build_query([
            'client_id' => $client->id,
            'redirect_uri' => $client->redirect_uris[0],
            'response_type' => 'code',
            'scope' => 'openid profile email',
            'state' => 'pkce-state',
            'code_challenge' => $challenge,
            'code_challenge_method' => 'S256',
            'account_confirmed' => 1,
        ]);

        $response = $this->actingAs($user)->get("/oauth/authorize?{$query}");
        $response->assertRedirect();

        $location = (string) $response->headers->get('Location');
        parse_str((string) parse_url($location, PHP_URL_QUERY), $params);

        $this->assertArrayHasKey('code', $params);

        return (string) $params['code'];
    }

    public function test_authorization_code_with_valid_pkce_exchanges_for_tokens(): void
    {
        $user = User::factory()->create();
        $secret = Str::random(64);
        $redirect = 'https://sahaja-ai.my.id/auth/sahaja-id/callback';

        $client = OAuthClient::create([
            'name' => 'SAHAJA AI',
            'secret' => $secret,
            'redirect' => $redirect,
            'redirect_uris' => [$redirect],
            'scopes' => ['openid', 'profile', 'email'],
            'personal_access_client' => false,
            'password_client' => false,
            'revoked' => false,
            'is_first_party' => true,
            'is_active' => true,
        ]);

        $verifier = Str::random(64);
        $code = $this->authorizeAndGetCode($user, $client, $verifier);

        $tokenResponse = $this->post('/oauth/token', [
            'grant_type' => 'authorization_code',
            'client_id' => $client->id,
            'client_secret' => $secret,
            'redirect_uri' => $redirect,
            'code' => $code,
            'code_verifier' => $verifier,
        ]);

        $tokenResponse->assertOk();
        $tokenResponse->assertJsonStructure([
            'token_type',
            'expires_in',
            'access_token',
            'refresh_token',
        ]);

        // Verify long-lived ~10-year token expiry (safe for 32-bit i386 timestamps < Jan 2038)
        $expiresIn = (int) $tokenResponse->json('expires_in');
        $this->assertGreaterThanOrEqual(315360000, $expiresIn);

        $issuedToken = Token::where('user_id', $user->id)->where('revoked', false)->latest('created_at')->first();
        $this->assertNotNull($issuedToken);
        $this->assertTrue($issuedToken->expires_at->greaterThan(now()->addYears(9)));
        $this->assertTrue($issuedToken->expires_at->lessThan(\Carbon\Carbon::create(2038, 1, 1)));

        // Also test /oauth/revoke
        $accessToken = $tokenResponse->json('access_token');
        $revokeResponse = $this->post('/oauth/revoke', [
            'token' => $accessToken,
            'client_id' => $client->id,
            'client_secret' => $secret,
        ]);

        $revokeResponse->assertOk()->assertJson(['revoked' => true]);
        $this->assertSame(0, Token::where('user_id', $user->id)->where('revoked', false)->count());
    }

    public function test_pkce_with_wrong_code_verifier_returns_400(): void
    {
        $user = User::factory()->create();
        $secret = Str::random(64);
        $redirect = 'https://cloud.sahaja-ai.my.id/auth/sahaja-id/callback';

        $client = OAuthClient::create([
            'name' => 'Cloud Sahaja',
            'secret' => $secret,
            'redirect' => $redirect,
            'redirect_uris' => [$redirect],
            'scopes' => ['openid', 'profile', 'email'],
            'personal_access_client' => false,
            'password_client' => false,
            'revoked' => false,
            'is_first_party' => true,
            'is_active' => true,
        ]);

        $verifier = Str::random(64);
        $code = $this->authorizeAndGetCode($user, $client, $verifier);

        $tokenResponse = $this->post('/oauth/token', [
            'grant_type' => 'authorization_code',
            'client_id' => $client->id,
            'client_secret' => $secret,
            'redirect_uri' => $redirect,
            'code' => $code,
            'code_verifier' => 'wrong-verifier-value-that-does-not-match',
        ]);

        $tokenResponse->assertStatus(400);
    }
}

