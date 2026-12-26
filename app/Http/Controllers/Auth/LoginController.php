<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\OAuthOriginResolver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function show(Request $request): View|RedirectResponse
    {
        $returnTo = $request->query('return_to');
        if (is_string($returnTo) && OAuthOriginResolver::isSafeInternalReturnUrl($returnTo)) {
            $request->session()->put('oauth_intended_url', $returnTo);
        } else {
            $sessionReturn = $request->session()->get('oauth_intended_url');
            $returnTo = (is_string($sessionReturn) && OAuthOriginResolver::isSafeInternalReturnUrl($sessionReturn))
                ? $sessionReturn
                : null;
        }

        $client = OAuthOriginResolver::extractClientFromUrl($returnTo);
        $redirectUri = OAuthOriginResolver::extractRedirectUriFromUrl($returnTo);
        $backUrl = OAuthOriginResolver::resolve($request, $client, $redirectUri);
        $clientDomain = $redirectUri ? (string) parse_url($redirectUri, PHP_URL_HOST) : null;

        if ($backUrl !== url('/')) {
            $request->session()->put('oauth_origin', $backUrl);
        }

        if (Auth::check()) {
            if (! Auth::user()->hasUsername()) {
                return redirect()->route('onboarding.username');
            }

            if ($returnTo) {
                return redirect()->to($returnTo);
            }

            return redirect()->route('dashboard');
        }

        return view('auth.login', [
            'backUrl' => $backUrl,
            'client' => $client,
            'clientDomain' => $clientDomain,
            'returnTo' => $returnTo,
        ]);
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing')->with('success', 'Anda telah keluar dari SAHAJA ID.');
    }
}
