<?php

namespace App\Models;

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Support\Facades\Crypt;
use Laravel\Passport\Client as BaseClient;

class OAuthClient extends BaseClient
{
    protected $table = 'oauth_clients';

    protected $fillable = [
        'user_id',
        'name',
        'secret',
        'provider',
        'redirect',
        'personal_access_client',
        'password_client',
        'revoked',
        'is_first_party',
        'is_active',
        'redirect_uris',
        'scopes',
        'description',
        'logo_url',
        'last_used_at',
    ];

    protected $hidden = [
        'secret',
    ];

    protected function casts(): array
    {
        return [
            'personal_access_client' => 'boolean',
            'password_client' => 'boolean',
            'revoked' => 'boolean',
            'is_first_party' => 'boolean',
            'is_active' => 'boolean',
            'redirect_uris' => 'array',
            'scopes' => 'array',
            'last_used_at' => 'datetime',
        ];
    }

    public function setSecretAttribute($value): void
    {
        $this->plainSecret = $value;

        if (is_null($value) || $value === '') {
            $this->attributes['secret'] = null;

            return;
        }

        $this->attributes['secret'] = Crypt::encryptString((string) $value);
    }

    public function getSecretAttribute($value): ?string
    {
        if (is_null($value) || $value === '') {
            return null;
        }

        try {
            return Crypt::decryptString($value);
        } catch (DecryptException) {
            return $value;
        }
    }

    public function isFirstParty(): bool
    {
        return (bool) $this->is_first_party;
    }

    public function skipsAuthorization(): bool
    {
        return $this->isFirstParty();
    }

    public function isActive(): bool
    {
        return (bool) $this->is_active && ! (bool) $this->revoked;
    }

    public function hasRedirectUri(string $uri): bool
    {
        $uris = is_array($this->redirect_uris) ? $this->redirect_uris : [];

        if (! empty($this->redirect)) {
            foreach (explode(',', (string) $this->redirect) as $legacyUri) {
                $trimmed = trim($legacyUri);
                if ($trimmed !== '') {
                    $uris[] = $trimmed;
                }
            }
        }

        return in_array($uri, array_unique($uris), true);
    }

    public function allowedScopes(): array
    {
        if (is_array($this->scopes) && count($this->scopes) > 0) {
            return $this->scopes;
        }

        return config('sahaja.oauth_scopes', ['openid', 'profile', 'email']);
    }

    public function auditLogs()
    {
        return $this->hasMany(OAuthAuditLog::class, 'client_id');
    }
}

