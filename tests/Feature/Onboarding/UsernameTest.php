<?php

namespace Tests\Feature\Onboarding;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UsernameTest extends TestCase
{
    use RefreshDatabase;

    public function test_valid_username_is_saved_and_generates_sahaja_email(): void
    {
        $user = User::factory()->withoutUsername()->create();

        $response = $this->actingAs($user)->post('/onboarding/username', [
            'username' => 'Andi.Pratama',
        ]);

        $response->assertRedirect(route('dashboard'));
        $user->refresh();
        $this->assertSame('andi.pratama', $user->username);
        $this->assertSame('andi.pratama@'.config('sahaja.domain'), $user->sahaja_email);
    }

    public function test_reserved_username_is_rejected(): void
    {
        $user = User::factory()->withoutUsername()->create();

        $response = $this->actingAs($user)->post('/onboarding/username', [
            'username' => 'admin',
        ]);

        $response->assertSessionHasErrors('username');
        $this->assertNull($user->fresh()->username);
    }

    public function test_duplicate_username_is_rejected(): void
    {
        User::factory()->create([
            'username' => 'takenuser',
            'sahaja_email' => 'takenuser@sahaja-ai.my.id',
        ]);

        $user = User::factory()->withoutUsername()->create();

        $response = $this->actingAs($user)->post('/onboarding/username', [
            'username' => 'takenuser',
        ]);

        $response->assertSessionHasErrors('username');
        $this->assertNull($user->fresh()->username);
    }

    public function test_invalid_regex_username_is_rejected(): void
    {
        $user = User::factory()->withoutUsername()->create();

        $response = $this->actingAs($user)->post('/onboarding/username', [
            'username' => '-bad_username-',
        ]);

        $response->assertSessionHasErrors('username');
        $this->assertNull($user->fresh()->username);
    }
}

