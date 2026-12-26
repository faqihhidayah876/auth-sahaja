<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\OAuthAuditLog;
use App\Models\User;
use App\Services\AuditLogger;
use App\Services\KnownAccountsCookie;
use App\Services\OAuthOriginResolver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Log;
use Laravel\Socialite\Facades\Socialite;
use Throwable;

class GoogleController extends Controller
{
    public function redirect(Request $request): RedirectResponse
    {
        $returnTo = $request->query('return_to');
        if (is_string($returnTo) && OAuthOriginResolver::isSafeInternalReturnUrl($returnTo)) {
            $request->session()->put('oauth_intended_url', $returnTo);
        }

        $origin = $request->query('origin');
        if (is_string($origin) && OAuthOriginResolver::isAllowedOrigin($origin)) {
            $request->session()->put('oauth_origin', OAuthOriginResolver::extractOrigin($origin));
        }

        $driver = Socialite::driver('google')
            ->scopes(config('sahaja.google_scopes', ['openid', 'email', 'profile']));

        $withParams = [];
        if ($request->filled('prompt')) {
            $withParams['prompt'] = (string) $request->query('prompt');
        }
        if ($request->filled('login_hint')) {
            $withParams['login_hint'] = (string) $request->query('login_hint');
        }

        if (! empty($withParams)) {
            $driver->with($withParams);
        }

        return $driver->redirect();
    }

    public function switch(Request $request): RedirectResponse
    {
        $previousUserId = Auth::id();

        $returnTo = $request->query('return_to');
        if (! is_string($returnTo) || ! OAuthOriginResolver::isSafeInternalReturnUrl($returnTo)) {
            $sessionReturn = $request->session()->get('oauth_intended_url');
            $returnTo = (is_string($sessionReturn) && OAuthOriginResolver::isSafeInternalReturnUrl($sessionReturn))
                ? $sessionReturn
                : null;
        }

        $client = OAuthOriginResolver::extractClientFromUrl($returnTo);
        $redirectUri = OAuthOriginResolver::extractRedirectUriFromUrl($returnTo);
        $origin = OAuthOriginResolver::resolve($request, $client, $redirectUri);
        $emailHint = trim((string) $request->query('email', ''));

        OAuthAuditLog::record('account_switched', [
            'user_id' => $previousUserId,
            'client_id' => $client?->id,
            'metadata' => [
                'has_login_hint' => $emailHint !== '',
            ],
        ]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($returnTo) {
            $request->session()->put('oauth_intended_url', $returnTo);
        }
        if ($origin !== url('/')) {
            $request->session()->put('oauth_origin', $origin);
        }

        $params = ['prompt' => 'select_account'];
        if ($emailHint !== '' && filter_var($emailHint, FILTER_VALIDATE_EMAIL)) {
            $params['login_hint'] = strtolower($emailHint);
        }

        return Socialite::driver('google')
            ->scopes(config('sahaja.google_scopes', ['openid', 'email', 'profile']))
            ->with($params)
            ->redirect();
    }

    public function callback(Request $request): RedirectResponse
    {
        $origin = $request->session()->get('oauth_origin');
        $loginParams = is_string($origin) && $origin !== '' ? ['origin' => $origin] : [];

        try {
            $googleUser = Socialite::driver('google')->user();
        } catch (Throwable $e) {
            Log::warning('Google OAuth callback failed', ['error' => $e->getMessage()]);

            return redirect()->route('login', $loginParams)
                ->with('error', 'Gagal masuk dengan Google. Silakan coba lagi.');
        }

        $googleId = (string) $googleUser->getId();
        $email = strtolower((string) $googleUser->getEmail());

        if ($googleId === '' || $email === '') {
            return redirect()->route('login', $loginParams)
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
                return redirect()->route('login', $loginParams)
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

        Cookie::queue(KnownAccountsCookie::remember($request, $user));
        AuditLogger::login($user, ['provider' => 'google']);

        $intendedOAuth = $request->session()->get('oauth_intended_url');

        if (! $user->hasUsername()) {
            return redirect()->route('onboarding.username');
        }

        if (is_string($intendedOAuth) && OAuthOriginResolver::isSafeInternalReturnUrl($intendedOAuth)) {
            $request->session()->forget(['oauth_intended_url', 'oauth_origin']);

            return redirect()->to(OAuthOriginResolver::ensureAccountConfirmed($intendedOAuth));
        }

        return redirect()->intended(route('dashboard'));
    }
}
