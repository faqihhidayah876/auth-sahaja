<?php

namespace App\Providers;

use App\Models\OAuthClient;
use App\Services\AuditLogger;
use Carbon\Carbon;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Laravel\Passport\Events\AccessTokenCreated;
use Laravel\Passport\Events\RefreshTokenCreated;
use Laravel\Passport\Passport;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        Passport::ignoreRoutes();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Practically permanent (until end of 2036) while staying safely below the 32-bit i386 Y2038 limit (Jan 19, 2038).
        $longLivedExpiry = Carbon::create(2036, 12, 31, 23, 59, 59);

        Passport::tokensExpireIn($longLivedExpiry);
        Passport::refreshTokensExpireIn($longLivedExpiry);
        Passport::personalAccessTokensExpireIn($longLivedExpiry);
        Passport::$passwordGrantEnabled = false;
        Passport::useClientModel(OAuthClient::class);
        Passport::tokensCan(config('sahaja.oauth_scope_descriptions', [
            'openid' => 'Akses identitas dasar SAHAJA ID Anda',
            'profile' => 'Akses nama lengkap dan foto profil Anda',
            'email' => 'Akses alamat email SAHAJA dan email Google Anda',
        ]));

        $this->configureRateLimiting();
        $this->registerPassportEventListeners();
    }

    protected function configureRateLimiting(): void
    {
        RateLimiter::for('auth-flow', function (Request $request) {
            return Limit::perMinute(20)->by($request->ip());
        });

        RateLimiter::for('oauth-token', function (Request $request) {
            return Limit::perMinute(30)->by($request->ip());
        });

        RateLimiter::for('api-user', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }

    protected function registerPassportEventListeners(): void
    {
        Event::listen(AccessTokenCreated::class, function (AccessTokenCreated $event) {
            $client = OAuthClient::find($event->clientId);
            if ($client) {
                $client->forceFill(['last_used_at' => now()])->save();
            }

            AuditLogger::tokenIssued($event->userId, $event->clientId, [
                'token_id' => $event->tokenId,
            ]);
        });

        Event::listen(RefreshTokenCreated::class, function (RefreshTokenCreated $event) {
            AuditLogger::tokenRefreshed(null, null, [
                'refresh_token_id' => $event->refreshTokenId,
                'access_token_id' => $event->accessTokenId,
            ]);
        });
    }
}
