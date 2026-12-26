<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleController extends Controller
{
    public function redirect(): RedirectResponse
    {
        return Socialite::driver('google')
            ->scopes(config('sahaja.google_scopes', ['openid', 'email', 'profile']))
            ->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            Log::warning('Google OAuth callback failed', ['error' => $e->getMessage()]);

            return redirect()->route('login')
                ->with('error', 'Gagal masuk dengan Google. Silakan coba lagi.');
        }

        $googleId = (string) $googleUser->getId();
        $email = strtolower((string) $googleUser->getEmail());

        if ($googleId === '' || $email === '') {
            return redirect()->route('login')
                ->with('error', 'Data akun Google tidak lengkap. Pastikan email Google tersedia.');
        }

        $user = User::where('google_id', $googleId)->first()
            ?? User::where('email', $email)->first();

        if (! $user) {
            $user = User::create([
                'name' => $googleUser->getName() ?: explode('@', $email)[0],
                'email' => $email,
                'google_id' => $googleId,
                'avatar' => $googleUser->getAvatar(),
                'email_verified' => true,
                'is_active' => true,
                'is_admin' => false,
                'last_login_at' => now(),
            ]);
        } else {
            if (! $user->is_active) {
                return redirect()->route('login')
                    ->with('error', 'Akun Anda dinonaktifkan. Hubungi administrator untuk informasi lebih lanjut.');
            }

            $user->forceFill([
                'google_id' => $user->google_id ?: $googleId,
                'avatar' => $googleUser->getAvatar() ?: $user->avatar,
                'last_login_at' => now(),
            ])->save();
        }

        Auth::login($user, true);
        $request->session()->regenerate();

        AuditLogger::login($user, ['provider' => 'google']);

        if (! $user->hasUsername()) {
            return redirect()->route('onboarding.username');
        }

        return redirect()->intended(route('dashboard'));
    }
}

