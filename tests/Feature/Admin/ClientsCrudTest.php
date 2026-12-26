<?php

namespace Tests\Feature\Admin;

use App\Models\OAuthClient;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Laravel\Passport\Token;
use Tests\TestCase;

class ClientsCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_oauth_client(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->actingAs($admin)->post('/admin/clients', [
            'name' => 'SAHAJA Mail',
            'description' => 'TempMail client',
            'redirect_uris' => ['https://tempmail.sahaja-ai.my.id/auth/sahaja-id/callback'],
            'scopes' => ['openid', 'profile', 'email'],
            'is_first_party' => true,
            'is_active' => true,
        ]);

        $response->assertRedirect(route('admin.clients.index'));
        $response->assertSessionHas('client_credentials');

        $client = OAuthClient::where('name', 'SAHAJA Mail')->first();
        $this->assertNotNull($client);
        $this->assertTrue($client->is_first_party);
        $this->assertTrue($client->is_active);
        $this->assertSame(['https://tempmail.sahaja-ai.my.id/auth/sahaja-id/callback'], $client->redirect_uris);
        $this->assertSame(['openid', 'profile', 'email'], $client->scopes);
        $this->assertNotEmpty($client->secret);
    }

    public function test_non_admin_is_forbidden_from_admin_routes(): void
    {
        $user = User::factory()->create(['is_admin' => false]);

        $this->actingAs($user)->get('/admin/clients')->assertForbidden();
        $this->actingAs($user)->post('/admin/clients', ['name' => 'Test'])->assertForbidden();
    }

    public function test_admin_can_update_oauth_client(): void
    {
        $admin = User::factory()->admin()->create();
        $client = OAuthClient::create([
            'user_id' => $admin->id,
            'name' => 'Old Name',
            'secret' => Str::random(64),
            'redirect' => 'https://old.sahaja-ai.my.id/callback',
            'redirect_uris' => ['https://old.sahaja-ai.my.id/callback'],
            'scopes' => ['openid'],
            'personal_access_client' => false,
            'password_client' => false,
            'revoked' => false,
            'is_first_party' => false,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->put("/admin/clients/{$client->id}", [
            'name' => 'Cloud Sahaja',
            'redirect_uris' => ['https://cloud.sahaja-ai.my.id/auth/sahaja-id/callback'],
            'scopes' => ['openid', 'email'],
            'is_first_party' => true,
            'is_active' => true,
        ]);

        $response->assertRedirect(route('admin.clients.index'));
        $client->refresh();
        $this->assertSame('Cloud Sahaja', $client->name);
        $this->assertTrue($client->is_first_party);
        $this->assertSame(['https://cloud.sahaja-ai.my.id/auth/sahaja-id/callback'], $client->redirect_uris);
    }

    public function test_admin_can_regenerate_client_secret(): void
    {
        $admin = User::factory()->admin()->create();
        $oldSecret = Str::random(64);
        $client = OAuthClient::create([
            'user_id' => $admin->id,
            'name' => 'SAHAJA AI',
            'secret' => $oldSecret,
            'redirect' => 'https://sahaja-ai.my.id/callback',
            'redirect_uris' => ['https://sahaja-ai.my.id/callback'],
            'scopes' => ['openid'],
            'personal_access_client' => false,
            'password_client' => false,
            'revoked' => false,
            'is_first_party' => true,
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->post("/admin/clients/{$client->id}/regenerate-secret");

        $response->assertRedirect(route('admin.clients.index'));
        $client->refresh();
        $this->assertNotSame($oldSecret, $client->secret);
        $this->assertSame(64, strlen((string) $client->secret));
    }

    public function test_toggling_client_inactive_revokes_all_its_tokens(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $client = OAuthClient::create([
            'user_id' => $admin->id,
            'name' => 'SAHAJA Store',
            'secret' => Str::random(64),
            'redirect' => 'https://store.sahaja-ai.my.id/callback',
            'redirect_uris' => ['https://store.sahaja-ai.my.id/callback'],
            'scopes' => ['openid'],
            'personal_access_client' => false,
            'password_client' => false,
            'revoked' => false,
            'is_first_party' => true,
            'is_active' => true,
        ]);

        $token = Token::create([
            'id' => Str::random(80),
            'user_id' => $user->id,
            'client_id' => $client->id,
            'name' => null,
            'scopes' => ['openid'],
            'revoked' => false,
            'expires_at' => now()->addDays(15),
        ]);

        $response = $this->actingAs($admin)->post("/admin/clients/{$client->id}/toggle");

        $response->assertRedirect();
        $this->assertFalse($client->fresh()->is_active);
        $this->assertTrue((bool) $token->fresh()->revoked);
    }
}

