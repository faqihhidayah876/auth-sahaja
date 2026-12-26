<?php

namespace App\Services;

use App\Models\OAuthAuditLog;
use App\Models\OAuthClient;
use App\Models\User;

class AuditLogger
{
    public static function login(User $user, array $metadata = []): OAuthAuditLog
    {
        return OAuthAuditLog::record('login', [
            'user_id' => $user->id,
            'metadata' => $metadata ?: null,
        ]);
    }

    public static function usernameBound(User $user): OAuthAuditLog
    {
        return OAuthAuditLog::record('username_bound', [
            'user_id' => $user->id,
            'metadata' => [
                'username' => $user->username,
                'sahaja_email' => $user->sahaja_email,
            ],
        ]);
    }

    public static function authorize(?User $user, OAuthClient $client, bool $autoApproved = false, array $metadata = []): OAuthAuditLog
    {
        return OAuthAuditLog::record($autoApproved ? 'authorize_auto' : 'authorize_approved', [
            'user_id' => $user?->id,
            'client_id' => $client->id,
            'metadata' => $metadata ?: null,
        ]);
    }

    public static function authorizeDenied(?User $user, ?OAuthClient $client, array $metadata = []): OAuthAuditLog
    {
        return OAuthAuditLog::record('authorize_denied', [
            'user_id' => $user?->id,
            'client_id' => $client?->id,
            'metadata' => $metadata ?: null,
        ]);
    }

    public static function tokenIssued(int|string|null $userId, int|string|null $clientId, array $metadata = []): OAuthAuditLog
    {
        return OAuthAuditLog::record('token_issued', [
            'user_id' => $userId ? (int) $userId : null,
            'client_id' => $clientId ? (int) $clientId : null,
            'metadata' => $metadata ?: null,
        ]);
    }

    public static function tokenRefreshed(int|string|null $userId, int|string|null $clientId, array $metadata = []): OAuthAuditLog
    {
        return OAuthAuditLog::record('token_refreshed', [
            'user_id' => $userId ? (int) $userId : null,
            'client_id' => $clientId ? (int) $clientId : null,
            'metadata' => $metadata ?: null,
        ]);
    }

    public static function tokenRevoked(int|string|null $userId, int|string|null $clientId, array $metadata = []): OAuthAuditLog
    {
        return OAuthAuditLog::record('token_revoked', [
            'user_id' => $userId ? (int) $userId : null,
            'client_id' => $clientId ? (int) $clientId : null,
            'metadata' => $metadata ?: null,
        ]);
    }

    public static function clientCreated(OAuthClient $client, ?User $admin = null): OAuthAuditLog
    {
        return OAuthAuditLog::record('client_created', [
            'user_id' => $admin?->id ?? auth()->id(),
            'client_id' => $client->id,
            'metadata' => [
                'name' => $client->name,
                'is_first_party' => $client->is_first_party,
                'is_public' => ! $client->confidential(),
            ],
        ]);
    }

    public static function clientUpdated(OAuthClient $client, ?User $admin = null, array $metadata = []): OAuthAuditLog
    {
        return OAuthAuditLog::record('client_updated', [
            'user_id' => $admin?->id ?? auth()->id(),
            'client_id' => $client->id,
            'metadata' => array_merge(['name' => $client->name], $metadata),
        ]);
    }

    public static function clientToggled(OAuthClient $client, ?User $admin = null): OAuthAuditLog
    {
        return OAuthAuditLog::record('client_toggled', [
            'user_id' => $admin?->id ?? auth()->id(),
            'client_id' => $client->id,
            'metadata' => [
                'name' => $client->name,
                'is_active' => $client->is_active,
            ],
        ]);
    }

    public static function clientDeleted(OAuthClient $client, ?User $admin = null): OAuthAuditLog
    {
        return OAuthAuditLog::record('client_deleted', [
            'user_id' => $admin?->id ?? auth()->id(),
            'client_id' => null,
            'metadata' => [
                'deleted_client_id' => $client->id,
                'name' => $client->name,
            ],
        ]);
    }

    public static function userToggled(User $targetUser, ?User $admin = null): OAuthAuditLog
    {
        return OAuthAuditLog::record('user_toggled', [
            'user_id' => $admin?->id ?? auth()->id(),
            'metadata' => [
                'target_user_id' => $targetUser->id,
                'target_email' => $targetUser->email,
                'is_active' => $targetUser->is_active,
            ],
        ]);
    }

    public static function adminPromoted(User $targetUser, ?User $admin = null): OAuthAuditLog
    {
        return OAuthAuditLog::record('admin_promoted', [
            'user_id' => $admin?->id ?? auth()->id(),
            'metadata' => [
                'target_user_id' => $targetUser->id,
                'target_email' => $targetUser->email,
            ],
        ]);
    }

    public static function adminDemoted(User $targetUser, ?User $admin = null): OAuthAuditLog
    {
        return OAuthAuditLog::record('admin_demoted', [
            'user_id' => $admin?->id ?? auth()->id(),
            'metadata' => [
                'target_user_id' => $targetUser->id,
                'target_email' => $targetUser->email,
            ],
        ]);
    }
}

