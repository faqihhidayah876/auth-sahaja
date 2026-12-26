<?php

namespace Tests\Feature\Audit;

use App\Models\OAuthAuditLog;
use App\Models\OAuthClient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class AuditLogTest extends TestCase
{
    use RefreshDatabase;

    public function test_google_login_records_login_audit_event(): void
    {
        $socialiteUser = new SocialiteUser;
        $socialiteUser->id = 'google-audit-1';
        $socialiteUser->name = 'Audit User';
        $socialiteUser->email = 'audit@gmail.com';
        $socialiteUser->avatar = 'https://lh3.googleusercontent.com/audit.jpg';

        $provider = Mockery::mock(Provider::class);
        $provider->shouldReceive('user')->once()->andReturn($socialiteUser);
        Socialite::shouldReceive('driver')->with('google')->once()->andReturn($provider);

        $this->get('/auth/google/callback')->assertRedirect(route('onboarding.username'));

        $this->assertDatabaseHas('oauth_audit_logs', [
            'event_type' => 'login',
        ]);
    }

    public function test_first_party_auto_authorize_records_authorize_auto_event(): void
    {
        $user = User::factory()->create();
        $redirect = 'https://tempmail.sahaja-ai.my.id/auth/sahaja-id/callback';

        $client = OAuthClient::create([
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

        $query = http_build_query([
            'client_id' => $client->id,
            'redirect_uri' => $redirect,
            'response_type' => 'code',
            'scope' => 'openid email',
            'state' => 'audit-state',
            'account_confirmed' => 1,
        ]);

        $this->actingAs($user)->get("/oauth/authorize?{$query}")->assertRedirect();

        $log = OAuthAuditLog::where('event_type', 'authorize_auto')->first();
        $this->assertNotNull($log);
        $this->assertSame($user->id, $log->user_id);
        $this->assertSame($client->id, $log->client_id);
    }
}

