<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Passport\Passport;
use Tests\TestCase;

class UserInfoTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_user_without_token_returns_401(): void
    {
        $response = $this->getJson('/api/user');

        $response->assertUnauthorized();
    }

    public function test_api_user_with_valid_openid_token_returns_expected_schema(): void
    {
        $user = User::factory()->create([
            'name' => 'Faqih Hidayah',
            'username' => 'faqihdev',
            'sahaja_email' => 'faqihdev@sahaja-ai.my.id',
            'email' => 'faqihdev@gmail.com',
            'email_verified' => true,
            'is_admin' => false,
        ]);

        Passport::actingAs($user, ['openid', 'profile', 'email']);

        $response = $this->getJson('/api/user');

        $response->assertOk()->assertExactJson([
            'id' => $user->id,
            'name' => 'Faqih Hidayah',
            'username' => 'faqihdev',
            'sahaja_email' => 'faqihdev@sahaja-ai.my.id',
            'email' => 'faqihdev@gmail.com',
            'avatar' => $user->avatar,
            'email_verified' => true,
            'is_admin' => false,
        ]);
    }

    public function test_api_user_without_openid_scope_returns_403(): void
    {
        $user = User::factory()->create();

        Passport::actingAs($user, ['email']);

        $response = $this->getJson('/api/user');

        $response->assertForbidden();
    }
}

