<?php

namespace App\Http\Middleware;

use App\Models\OAuthClient;
use App\Services\OAuthOriginResolver;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class InterceptOAuthAuthorize
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->is('oauth/authorize') || ! $request->isMethod('GET') || $request->expectsJson()) {
            return $next($request);
        }

        $client = OAuthClient::find($request->query('client_id'));
        $origin = OAuthOriginResolver::resolve($request, $client);
        $fullUrl = $request->fullUrl();

        // Guest user -> store authorize URL + origin and send to Google-like /login
        if (! Auth::check()) {
            $request->session()->put('oauth_intended_url', $fullUrl);
            $request->session()->put('oauth_origin', $origin);

            return redirect()->route('login', [
                'return_to' => $fullUrl,
                'origin' => $origin,
            ]);
        }

        // Authenticated user without explicit account confirmation -> show Account Chooser
        if (! $request->boolean('account_confirmed')) {
            $request->session()->put('oauth_intended_url', $fullUrl);
            $request->session()->put('oauth_origin', $origin);

            return redirect()->route('oauth.chooser', array_merge(
                $request->query(),
                ['origin' => $origin]
            ));
        }

        // Confirmed -> continue to Passport AuthorizationController
        return $next($request);
    }
}

