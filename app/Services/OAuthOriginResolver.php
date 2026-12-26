<?php

namespace App\Services;

use App\Models\OAuthClient;
use Illuminate\Http\Request;

class OAuthOriginResolver
{
    public static function resolve(Request $request, ?OAuthClient $client = null, ?string $redirectUri = null): string
    {
        $candidates = [
            $request->query('origin'),
            $request->session()->get('oauth_origin'),
            self::extractOrigin($redirectUri ?? (string) $request->query('redirect_uri', '')),
            self::extractOrigin((string) $request->headers->get('referer', ''), true),
        ];

        foreach ($candidates as $candidate) {
            if (! is_string($candidate) || trim($candidate) === '') {
                continue;
            }

            $normalized = self::extractOrigin($candidate);
            if ($normalized && self::isAllowedOrigin($normalized, $client)) {
                return $normalized;
            }
        }

        return url('/');
    }

    public static function isAllowedOrigin(?string $url, ?OAuthClient $client = null): bool
    {
        if (! is_string($url) || trim($url) === '') {
            return false;
        }

        $parsed = parse_url($url);
        if (! is_array($parsed)) {
            return false;
        }

        $scheme = strtolower((string) ($parsed['scheme'] ?? ''));
        $host = strtolower((string) ($parsed['host'] ?? ''));

        if (! in_array($scheme, ['http', 'https'], true) || $host === '') {
            return false;
        }

        $domain = strtolower((string) config('sahaja.domain', 'sahaja-ai.my.id'));

        if ($host === $domain || str_ends_with($host, '.'.$domain)) {
            return true;
        }

        if (in_array($host, ['localhost', '127.0.0.1'], true)) {
            return true;
        }

        if ($client) {
            foreach (self::clientRedirectHosts($client) as $allowedHost) {
                if ($host === $allowedHost) {
                    return true;
                }
            }
        }

        // Also allow host matching any active registered client's redirect_uri
        $activeClients = OAuthClient::query()
            ->where('is_active', true)
            ->where('revoked', false)
            ->get(['redirect', 'redirect_uris']);

        foreach ($activeClients as $activeClient) {
            foreach (self::clientRedirectHosts($activeClient) as $allowedHost) {
                if ($host === $allowedHost) {
                    return true;
                }
            }
        }

        return false;
    }

    public static function extractOrigin(?string $url, bool $excludeCurrentAppHost = false): ?string
    {
        if (! is_string($url) || trim($url) === '') {
            return null;
        }

        $parsed = parse_url(trim($url));
        if (! is_array($parsed) || empty($parsed['scheme']) || empty($parsed['host'])) {
            return null;
        }

        $scheme = strtolower((string) $parsed['scheme']);
        $host = strtolower((string) $parsed['host']);
        if (! in_array($scheme, ['http', 'https'], true)) {
            return null;
        }

        if ($excludeCurrentAppHost) {
            $appHost = strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST));
            if ($appHost !== '' && $host === $appHost) {
                return null;
            }
        }

        $port = isset($parsed['port']) ? ':'.$parsed['port'] : '';

        return "{$scheme}://{$host}{$port}";
    }

    public static function ensureAccountConfirmed(string $url): string
    {
        $parsed = parse_url($url);
        if (! is_array($parsed)) {
            return $url;
        }

        $query = [];
        if (! empty($parsed['query'])) {
            parse_str($parsed['query'], $query);
        }

        $query['account_confirmed'] = '1';

        $scheme = isset($parsed['scheme']) ? $parsed['scheme'].'://' : '';
        $host = $parsed['host'] ?? '';
        $port = isset($parsed['port']) ? ':'.$parsed['port'] : '';
        $path = $parsed['path'] ?? '';

        return "{$scheme}{$host}{$port}{$path}?".http_build_query($query);
    }

    public static function extractClientFromUrl(?string $url): ?OAuthClient
    {
        if (! is_string($url) || trim($url) === '') {
            return null;
        }

        $queryString = (string) parse_url($url, PHP_URL_QUERY);
        if ($queryString === '') {
            return null;
        }

        parse_str($queryString, $params);
        $clientId = $params['client_id'] ?? null;

        if (empty($clientId)) {
            return null;
        }

        $client = OAuthClient::find($clientId);

        return ($client && $client->isActive()) ? $client : null;
    }

    public static function extractRedirectUriFromUrl(?string $url): ?string
    {
        if (! is_string($url) || trim($url) === '') {
            return null;
        }

        $queryString = (string) parse_url($url, PHP_URL_QUERY);
        if ($queryString === '') {
            return null;
        }

        parse_str($queryString, $params);

        return isset($params['redirect_uri']) && is_string($params['redirect_uri'])
            ? $params['redirect_uri']
            : null;
    }

    public static function isSafeInternalReturnUrl(?string $url): bool
    {
        if (! is_string($url) || trim($url) === '') {
            return false;
        }

        $trimmed = trim($url);
        if (str_starts_with($trimmed, '/oauth/authorize')) {
            return true;
        }

        $parsed = parse_url($trimmed);
        if (! is_array($parsed)) {
            return false;
        }

        $path = (string) ($parsed['path'] ?? '');
        if (! str_starts_with($path, '/oauth/authorize')) {
            return false;
        }

        $host = strtolower((string) ($parsed['host'] ?? ''));
        $appHost = strtolower((string) parse_url((string) config('app.url'), PHP_URL_HOST));
        $reqHost = strtolower((string) request()?->getHost());

        return $host === '' || $host === $appHost || $host === $reqHost;
    }

    protected static function clientRedirectHosts(OAuthClient $client): array
    {
        $uris = is_array($client->redirect_uris) ? $client->redirect_uris : [];
        if (! empty($client->redirect)) {
            foreach (explode(',', (string) $client->redirect) as $uri) {
                $uris[] = trim($uri);
            }
        }

        $hosts = [];
        foreach ($uris as $uri) {
            $host = strtolower((string) parse_url((string) $uri, PHP_URL_HOST));
            if ($host !== '') {
                $hosts[] = $host;
            }
        }

        return array_values(array_unique($hosts));
    }
}

