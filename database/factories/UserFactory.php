<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected $model = User::class;

    public function definition(): array
    {
        $username = strtolower(fake()->unique()->bothify('user###??'));
        $domain = config('sahaja.domain', 'sahaja-ai.my.id');

        return [
            'name' => fake()->name(),
            'username' => $username,
            'sahaja_email' => "{$username}@{$domain}",
            'email' => fake()->unique()->safeEmail(),
            'google_id' => (string) fake()->unique()->numerify('10####################'),
            'avatar' => 'https://lh3.googleusercontent.com/a/default-user',
            'email_verified' => true,
            'is_admin' => false,
            'is_active' => true,
            'last_login_at' => now(),
            'remember_token' => Str::random(10),
        ];
    }

    public function withoutUsername(): static
    {
        return $this->state(fn () => [
            'username' => null,
            'sahaja_email' => null,
        ]);
    }

    public function admin(): static
    {
        return $this->state(fn () => [
            'is_admin' => true,
        ]);
    }

    public function inactive(): static
    {
        return $this->state(fn () => [
            'is_active' => false,
        ]);
    }
}
