<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OAuthClient;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Laravel\Passport\RefreshToken;
use Laravel\Passport\Token;

class ClientsController extends Controller
{
    public function index(Request $request): View
    {
        $query = OAuthClient::query()
            ->withCount(['tokens as active_tokens_count' => function ($q) {
                $q->where('revoked', false)
                    ->where(function ($inner) {
                        $inner->whereNull('expires_at')
                            ->orWhere('expires_at', '>', now());
                    });
            }]);

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('id', 'like', "%{$search}%");
            });
        }

        $filter = (string) $request->query('filter', 'all');
        if ($filter === 'active') {
            $query->where('is_active', true)->where('revoked', false);
        } elseif ($filter === 'first_party') {
            $query->where('is_first_party', true);
        } elseif ($filter === 'inactive') {
            $query->where(function ($q) {
                $q->where('is_active', false)->orWhere('revoked', true);
            });
        }

        $clients = $query->latest()->paginate(15)->withQueryString();

        return view('admin.clients.index', compact('clients', 'filter'));
    }

    public function create(): View
    {
        return view('admin.clients.form', [
            'client' => null,
            'availableScopes' => config('sahaja.oauth_scopes', ['openid', 'profile', 'email']),
            'scopeDescriptions' => config('sahaja.oauth_scope_descriptions', []),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->normalizeRedirectUris($request);

        $availableScopes = config('sahaja.oauth_scopes', ['openid', 'profile', 'email']);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'logo_url' => ['nullable', 'url', 'max:255'],
            'redirect_uris' => ['required', 'array', 'min:1', 'max:5'],
            'redirect_uris.*' => [
                'required',
                'url',
                'max:500',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (str_contains((string) $value, '*')) {
                        $fail('Redirect URI tidak boleh mengandung wildcard (*).');
                    }
                },
            ],
            'scopes' => ['required', 'array', 'min:1'],
            'scopes.*' => ['required', 'string', Rule::in($availableScopes)],
            'is_first_party' => ['nullable', 'boolean'],
            'is_public' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $redirectUris = array_values(array_unique($validated['redirect_uris']));
        $isPublic = $request->boolean('is_public', false);
        $plainSecret = $isPublic ? null : Str::random(64);

        $client = OAuthClient::create([
            'user_id' => $request->user()->id,
            'name' => trim($validated['name']),
            'secret' => $plainSecret,
            'redirect' => implode(',', $redirectUris),
            'personal_access_client' => false,
            'password_client' => false,
            'revoked' => false,
            'is_first_party' => $request->boolean('is_first_party', false),
            'is_active' => $request->boolean('is_active', true),
            'redirect_uris' => $redirectUris,
            'scopes' => array_values(array_unique($validated['scopes'])),
            'description' => $validated['description'] ?? null,
            'logo_url' => $validated['logo_url'] ?? null,
        ]);

        AuditLogger::clientCreated($client, $request->user());

        return redirect()->route('admin.clients.index')
            ->with('success', "Client '{$client->name}' berhasil dibuat.")
            ->with('client_credentials', [
                'id' => $client->id,
                'name' => $client->name,
                'secret' => $plainSecret,
                'is_public' => $isPublic,
            ]);
    }

    public function edit(OAuthClient $client): View
    {
        return view('admin.clients.form', [
            'client' => $client,
            'availableScopes' => config('sahaja.oauth_scopes', ['openid', 'profile', 'email']),
            'scopeDescriptions' => config('sahaja.oauth_scope_descriptions', []),
        ]);
    }

    public function update(Request $request, OAuthClient $client): RedirectResponse
    {
        $this->normalizeRedirectUris($request);

        $availableScopes = config('sahaja.oauth_scopes', ['openid', 'profile', 'email']);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:500'],
            'logo_url' => ['nullable', 'url', 'max:255'],
            'redirect_uris' => ['required', 'array', 'min:1', 'max:5'],
            'redirect_uris.*' => [
                'required',
                'url',
                'max:500',
                function (string $attribute, mixed $value, \Closure $fail) {
                    if (str_contains((string) $value, '*')) {
                        $fail('Redirect URI tidak boleh mengandung wildcard (*).');
                    }
                },
            ],
            'scopes' => ['required', 'array', 'min:1'],
            'scopes.*' => ['required', 'string', Rule::in($availableScopes)],
            'is_first_party' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $redirectUris = array_values(array_unique($validated['redirect_uris']));
        $wasActive = $client->is_active;
        $newActive = $request->boolean('is_active', false);

        $client->forceFill([
            'name' => trim($validated['name']),
            'redirect' => implode(',', $redirectUris),
            'redirect_uris' => $redirectUris,
            'scopes' => array_values(array_unique($validated['scopes'])),
            'is_first_party' => $request->boolean('is_first_party', false),
            'is_active' => $newActive,
            'description' => $validated['description'] ?? null,
            'logo_url' => $validated['logo_url'] ?? null,
        ])->save();

        if ($wasActive && ! $newActive) {
            $this->revokeClientTokens($client);
        }

        AuditLogger::clientUpdated($client, $request->user());

        return redirect()->route('admin.clients.index')
            ->with('success', "Client '{$client->name}' berhasil diperbarui.");
    }

    public function regenerateSecret(Request $request, OAuthClient $client): RedirectResponse
    {
        if (! $client->confidential()) {
            return back()->with('error', 'Public PKCE client tidak memiliki client secret.');
        }

        $newSecret = Str::random(64);
        $client->secret = $newSecret;
        $client->save();

        AuditLogger::clientUpdated($client, $request->user(), ['action' => 'regenerate_secret']);

        return redirect()->route('admin.clients.index')
            ->with('success', "Client secret untuk '{$client->name}' berhasil di-generate ulang.")
            ->with('client_credentials', [
                'id' => $client->id,
                'name' => $client->name,
                'secret' => $newSecret,
                'is_public' => false,
            ]);
    }

    public function toggle(Request $request, OAuthClient $client): RedirectResponse
    {
        $client->is_active = ! $client->is_active;
        $client->save();

        if (! $client->is_active) {
            $this->revokeClientTokens($client);
        }

        AuditLogger::clientToggled($client, $request->user());

        $statusLabel = $client->is_active ? 'diaktifkan' : 'dinonaktifkan dan seluruh token aktif dicabut';

        return back()->with('success', "Client '{$client->name}' berhasil {$statusLabel}.");
    }

    public function destroy(Request $request, OAuthClient $client): RedirectResponse
    {
        $activeTokensCount = Token::query()
            ->where('client_id', $client->id)
            ->where('revoked', false)
            ->where(function ($q) {
                $q->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->count();

        if ($activeTokensCount > 0) {
            return back()->with('error', "Client '{$client->name}' masih memiliki {$activeTokensCount} token aktif. Nonaktifkan client terlebih dahulu untuk mencabut semua token.");
        }

        $name = $client->name;
        AuditLogger::clientDeleted($client, $request->user());
        $client->delete();

        return redirect()->route('admin.clients.index')
            ->with('success', "Client '{$name}' berhasil dihapus.");
    }

    protected function normalizeRedirectUris(Request $request): void
    {
        $raw = $request->input('redirect_uris');
        if (is_string($raw)) {
            $lines = preg_split('/\r\n|\r|\n/', $raw) ?: [];
            $cleaned = array_values(array_filter(array_map('trim', $lines), fn ($line) => $line !== ''));
            $request->merge(['redirect_uris' => $cleaned]);
        }
    }

    protected function revokeClientTokens(OAuthClient $client): void
    {
        $tokenIds = Token::where('client_id', $client->id)
            ->where('revoked', false)
            ->pluck('id');

        if ($tokenIds->isNotEmpty()) {
            Token::whereIn('id', $tokenIds)->update(['revoked' => true]);
            RefreshToken::whereIn('access_token_id', $tokenIds)->update(['revoked' => true]);
        }
    }
}

