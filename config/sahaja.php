<?php

return [
    'domain' => env('TEMPMAIL_DOMAIN', 'sahaja-ai.my.id'),
    'reserved_usernames' => [
        'admin', 'administrator', 'faqih', 'postmaster', 'abuse', 'root',
        'noreply', 'no-reply', 'support', 'info', 'security', 'contact',
        'mailer-daemon', 'hostmaster', 'webmaster', 'www', 'api', 'auth',
        'sahaja', 'cloud', 'drive', 'store', 'mail', 'tempmail', 'sso',
        'system', 'dmarc', 'spf', 'dkim', 'bounce', 'bounces',
    ],
    'username_regex' => '/^[a-z0-9]([a-z0-9._-]{1,28}[a-z0-9])?$/',
    'username_min' => 3,
    'username_max' => 30,
    'google_scopes' => ['openid', 'email', 'profile'],
    'oauth_scopes' => ['openid', 'profile', 'email'],
    'oauth_scope_descriptions' => [
        'openid' => 'Akses identitas dasar SAHAJA ID Anda (ID, username, status akun)',
        'profile' => 'Akses informasi profil Anda (nama lengkap dan foto profil)',
        'email' => 'Akses alamat email SAHAJA (@sahaja-ai.my.id) dan email Google Anda',
    ],
];

