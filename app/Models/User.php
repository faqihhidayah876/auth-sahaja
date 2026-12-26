<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Passport\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'sahaja_email',
        'email',
        'google_id',
        'avatar',
        'email_verified',
        'is_admin',
        'is_active',
        'last_login_at',
    ];

    protected $hidden = [
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified' => 'boolean',
            'is_admin' => 'boolean',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
        ];
    }

    public function hasUsername(): bool
    {
        return ! empty($this->username);
    }

    public function isAdmin(): bool
    {
        return (bool) $this->is_admin;
    }

    public function auditLogs()
    {
        return $this->hasMany(OAuthAuditLog::class);
    }
}
