<?php

namespace App\Http\Controllers\OAuth;

use App\Http\Controllers\Controller;
use App\Models\OAuthAuditLog;
use App\Models\OAuthClient;
use App\Services\KnownAccountsCookie;
use App\Services\OAuthOriginResolver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountChooserController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        $user = $request->user();

        if (! $user->is_active) {
            abort(403, 'Akun Anda dinonaktifkan.');
        }

        if (! $user->hasUsername()) {
            return redirect()->route('onboarding.username');
        }

        $clientId = $request->query('client_id');
        $redirectUri = (string) $request->query('redirect_uri', '');
        $intendedUrl = (string) $request->session()->get('oauth_intended_url', '');

        if (empty($clientId) && $intendedUrl !== '') {
            $client = OAuthOriginResolver::extractClientFromUrl($intendedUrl);
            $redirectUri = $redirectUri ?: (string) OAuthOriginResolver::extractRedirectUriFromUrl($intendedUrl);
        } else {
            $client = $clientId ? OAuthClient::find($clientId) : null;
        }

        if (! $client || ! $client->isActive()) {
            abort(403, 'OAuth client tidak ditemukan atau tidak aktif.');
        }

        if ($redirectUri === '' || ! $client->hasRedirectUri($redirectUri)) {
            abort(403, 'Redirect URI tidak terdaftar atau tidak cocok persis.');
        }

        $origin = OAuthOriginResolver::resolve($request, $client, $redirectUri);
        $clientDomain = (string) parse_url($redirectUri, PHP_URL_HOST);

        // Build authorize URL from query params (excluding origin & account_confirmed) or session
        $oauthParams = collect($request->query())
            ->except(['origin', 'account_confirmed'])
            ->all();

        if (! empty($oauthParams['client_id']) && ! empty($oauthParams['redirect_uri'])) {
            $authorizeUrl = route('passport.authorizations.authorize', $oauthParams);
        } elseif ($intendedUrl !== '') {
            $authorizeUrl = $intendedUrl;
        } else {
            $authorizeUrl = route('passport.authorizations.authorize', [
                'client_id' => $client->id,
                'redirect_uri' => $redirectUri,
                'response_type' => 'code',
            ]);
        }

        $request->session()->put('oauth_intended_url', $authorizeUrl);
        $request->session()->put('oauth_origin', $origin);

        $confirmUrl = OAuthOriginResolver::ensureAccountConfirmed($authorizeUrl);
        $switchBaseUrl = route('auth.google.switch', [
            'return_to' => $authorizeUrl,
            'origin' => $origin,
        ]);

        // Build account list: active user first + known accounts from cookie (excluding active user)
        $accounts = [[
            'id' => $user->id,
            'name' => $user->name,
            'email' => strtolower((string) $user->email),
            'username' => $user->username,
            'sahaja_email' => $user->sahaja_email,
            'avatar' => $user->avatar,
            'current' => true,
            'target_url' => $confirmUrl,
        ]];

        foreach (KnownAccountsCookie::get($request) as $known) {
            $sameId = isset($known['id']) && (int) $known['id'] === (int) $user->id;
            $sameEmail = strtolower((string) ($known['email'] ?? '')) === strtolower((string) $user->email);

            if ($sameId || $sameEmail) {
                continue;
            }

            $accounts[] = array_merge($known, [
                'current' => false,
                'target_url' => route('auth.google.switch', [
                    'email' => $known['email'],
                    'return_to' => $authorizeUrl,
                    'origin' => $origin,
                ]),
            ]);
        }

        OAuthAuditLog::record('account_chooser_viewed', [
            'user_id' => $user->id,
            'client_id' => $client->id,
            'metadata' => [
                'known_accounts_count' => count($accounts),
            ],
        ]);

        return view('oauth.account-chooser', [
            'client' => $client,
            'clientDomain' => $clientDomain,
            'backUrl' => $origin,
            'accounts' => $accounts,
            'confirmUrl' => $confirmUrl,
            'switchBaseUrl' => $switchBaseUrl,
        ]);
    }
}

