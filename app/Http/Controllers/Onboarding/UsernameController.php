<?php

namespace App\Http\Controllers\Onboarding;

use App\Http\Controllers\Controller;
use App\Services\AuditLogger;
use App\Services\KnownAccountsCookie;
use App\Services\OAuthOriginResolver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UsernameController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        if ($request->user()->hasUsername()) {
            return redirect()->route('dashboard');
        }

        return view('onboarding.username', [
            'domain' => config('sahaja.domain', 'sahaja-ai.my.id'),
            'reservedUsernames' => config('sahaja.reserved_usernames', []),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();

        if ($user->hasUsername()) {
            return redirect()->route('dashboard');
        }

        $usernameInput = strtolower(trim((string) $request->input('username', '')));
        $request->merge(['username' => $usernameInput]);

        $min = (int) config('sahaja.username_min', 3);
        $max = (int) config('sahaja.username_max', 30);
        $regex = (string) config('sahaja.username_regex', '/^[a-z0-9]([a-z0-9._-]{1,28}[a-z0-9])?$/');
        $reserved = config('sahaja.reserved_usernames', []);

        $validated = $request->validate([
            'username' => [
                'required',
                'string',
                "min:{$min}",
                "max:{$max}",
                "regex:{$regex}",
                Rule::notIn($reserved),
                Rule::unique('users', 'username'),
            ],
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.min' => "Username minimal {$min} karakter.",
            'username.max' => "Username maksimal {$max} karakter.",
            'username.regex' => 'Username hanya boleh berisi huruf kecil, angka, titik, garis bawah, atau tanda hubung, serta diawali dan diakhiri huruf/angka.',
            'username.not_in' => 'Username ini tidak tersedia karena dicadangkan oleh sistem.',
            'username.unique' => 'Username ini sudah digunakan oleh pengguna lain.',
        ]);

        $domain = config('sahaja.domain', 'sahaja-ai.my.id');
        $username = $validated['username'];

        $user->forceFill([
            'username' => $username,
            'sahaja_email' => "{$username}@{$domain}",
        ])->save();

        Cookie::queue(KnownAccountsCookie::remember($request, $user));
        AuditLogger::usernameBound($user);

        $intendedOAuth = $request->session()->pull('oauth_intended_url');
        if (is_string($intendedOAuth) && OAuthOriginResolver::isSafeInternalReturnUrl($intendedOAuth)) {
            $request->session()->forget('oauth_origin');

            return redirect()->to(OAuthOriginResolver::ensureAccountConfirmed($intendedOAuth));
        }

        return redirect()->intended(route('dashboard'))
            ->with('success', "Identitas {$user->sahaja_email} berhasil dibuat.");
    }
}
