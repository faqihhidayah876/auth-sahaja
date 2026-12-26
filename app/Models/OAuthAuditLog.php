<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OAuthAuditLog extends Model
{
    protected $table = 'oauth_audit_logs';

    protected $fillable = [
        'event_type',
        'user_id',
        'client_id',
        'ip_address',
        'user_agent',
        'metadata',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function client()
    {
        return $this->belongsTo(OAuthClient::class, 'client_id');
    }

    public static function record(string $eventType, array $data = []): self
    {
        return static::create([
            'event_type' => $eventType,
            'user_id' => $data['user_id'] ?? auth()->id(),
            'client_id' => $data['client_id'] ?? null,
            'ip_address' => request()?->ip(),
            'user_agent' => substr((string) request()?->userAgent(), 0, 1000),
            'metadata' => $data['metadata'] ?? null,
        ]);
    }
}

