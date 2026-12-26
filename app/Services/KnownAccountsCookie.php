<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Cookie as SymfonyCookie;

class KnownAccountsCookie
{
    public const COOKIE_NAME = 'sahaja_known_accounts';

    public const MAX_ACCOUNTS = 5;

    /**
     * Read known accounts stored in cookie.
     *
     * @return array<int, array<string, mixed>>
     */
    public static function get(Request $request): array
    {
        $raw = $request->cookie(self::COOKIE_NAME);
        if (! is_string($raw) || trim($raw) === '') {
            return [];
        }

        $decoded = json_decode($raw, true);
        if (! is_array($decoded)) {
            return [];
        }

        $accounts = [];
        foreach ($decoded as $item) {
            if (! is_array($item) || empty($item['email'])) {
                continue;
            }

            $accounts[] = [
                'id' => isset($item['id']) ? (int) $item['id'] : null,
                'name' => (string) ($item['name'] ?? ''),
                'email' => strtolower((string) $item['email']),
                'username' => isset($item['username']) ? (string) $item['username'] : null,
                'sahaja_email' => isset($item['sahaja_email']) ? (string) $item['sahaja_email'] : null,
                'avatar' => isset($item['avatar']) ? (string) $item['avatar'] : null,
                'last_login_at' => (string) ($item['last_login_at'] ?? ''),
            ];
        }

        return array_slice($accounts, 0, self::MAX_ACCOUNTS);
    }

    /**
     * Upsert the given user into the known accounts cookie (max 5, no tokens/secrets).
     */
    public static function remember(Request $request, User $user): SymfonyCookie
    {
        $existing = self::get($request);
        $email = strtolower((string) $user->email);

        $filtered = array_values(array_filter($existing, function (array $item) use ($user, $email) {
            $sameId = isset($item['id']) && (int) $item['id'] === (int) $user->id;
            $sameEmail = strtolower((string) ($item['email'] ?? '')) === $email;

            return ! $sameId && ! $sameEmail;
        }));

        $entry = [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $email,
            'username' => $user->username,
            'sahaja_email' => $user->sahaja_email,
            'avatar' => $user->avatar,
            'last_login_at' => ($user->last_login_at ?? now())->toIso8601String(),
        ];

        array_unshift($filtered, $entry);
        $trimmed = array_slice($filtered, 0, self::MAX_ACCOUNTS);

        return Cookie::make(
            self::COOKIE_NAME,
            json_encode($trimmed, JSON_UNESCAPED_SLASHES),
            60 * 24 * 30, // 30 days
            '/',
            null,
            app()->isProduction(),
            true,  // HttpOnly
            false,
            'lax'
        );
    }
}

