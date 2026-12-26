<?php

namespace App\Http\Middleware;

use App\Models\OAuthClient;
use App\Services\AuditLogger;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ValidateOAuthClient
{
    public function handle(Request $request, Closure $next): Response
    {
        $isTokenEndpoint = $request->is('oauth/token');
        $clientId = $request->input('client_id') ?? $request->getUser();

        if (empty($clientId)) {
            return $this->reject($isTokenEndpoint, 400, 'invalid_request', 'Parameter client_id wajib disertakan.');
        }

        $client = OAuthClient::find($clientId);

        if (! $client || ! $client->isActive()) {
            return $this->reject($isTokenEndpoint, $isTokenEndpoint ? 400 : 403, 'invalid_client', 'OAuth client tidak ditemukan atau tidak aktif.');
        }

        if ($isTokenEndpoint) {
            $grantType = (string) $request->input('grant_type', '');
            $redirectUri = $request->input('redirect_uri');

            if ($grantType === 'authorization_code' && ! empty($redirectUri) && ! $client->hasRedirectUri((string) $redirectUri)) {
                return $this->reject(true, 400, 'invalid_request', 'Redirect URI tidak cocok.');
            }

            return $next($request);
        }

        // /oauth/authorize endpoints (GET, POST, DELETE)
        if ($request->isMethod('GET')) {
            $redirectUri = (string) $request->query('redirect_uri', '');
            if ($redirectUri === '' || ! $client->hasRedirectUri($redirectUri)) {
                abort(403, 'Redirect URI tidak terdaftar atau tidak cocok persis.');
            }

            $state = (string) $request->query('state', '');
            if ($state === '') {
                return response('Parameter state wajib disertakan.', 400);
            }

            $scopeParam = trim((string) $request->query('scope', ''));
            $requestedScopes = $scopeParam === '' ? [] : preg_split('/\s+/', $scopeParam);
            $globalAllowed = config('sahaja.oauth_scopes', ['openid', 'profile', 'email']);
            $clientAllowed = $client->allowedScopes();

            foreach ($requestedScopes as $scope) {
                if (! in_array($scope, $globalAllowed, true) || ! in_array($scope, $clientAllowed, true)) {
                    return response()->json([
                        'error' => 'invalid_scope',
                        'error_description' => "Scope '{$scope}' tidak diizinkan untuk client ini.",
                    ], 400);
                }
            }

            $user = $request->user();
            if ($user) {
                if (! $user->is_active) {
                    abort(403, 'Akun Anda dinonaktifkan.');
                }

                if (! $user->hasUsername()) {
                    $request->session()->put('url.intended', $request->fullUrl());

                    return redirect()->route('onboarding.username');
                }
            }

            $response = $next($request);

            // Audit auto-approved first-party authorization
            if ($user && $client->skipsAuthorization() && $request->query('prompt') !== 'consent' && $response->isRedirection()) {
                $location = (string) $response->headers->get('Location', '');
                if (str_contains($location, 'code=')) {
                    $hasPkce = ! empty($request->query('code_challenge'));
                    AuditLogger::authorize($user, $client, true, [
                        'scopes' => $requestedScopes,
                        'pkce' => $hasPkce,
                        'warning' => $hasPkce ? null : 'PKCE code_challenge tidak disertakan',
                    ]);
                }
            }

            return $response;
        }

        $response = $next($request);

        $user = $request->user();
        if ($request->isMethod('POST')) {
            AuditLogger::authorize($user, $client, false, [
                'approved_via' => 'consent_screen',
            ]);
        } elseif ($request->isMethod('DELETE')) {
            AuditLogger::authorizeDenied($user, $client);
        }

        return $response;
    }

    protected function reject(bool $asJson, int $status, string $error, string $description): Response
    {
        if ($asJson) {
            return response()->json([
                'error' => $error,
                'error_description' => $description,
            ], $status);
        }

        abort($status, $description);
    }
}

