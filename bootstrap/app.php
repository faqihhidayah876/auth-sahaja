<?php

use App\Http\Middleware\EnsureHasUsername;
use App\Http\Middleware\EnsureIsAdmin;
use App\Http\Middleware\InterceptOAuthAuthorize;
use App\Http\Middleware\ValidateOAuthClient;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Middleware\CheckForAnyScope;
use Laravel\Passport\Http\Middleware\CheckScopes;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
        then: function () {
            Route::middleware('web')
                ->prefix('admin')
                ->name('admin.')
                ->group(base_path('routes/admin.php'));

            Route::prefix(config('passport.path', 'oauth'))
                ->name('passport.')
                ->group(base_path('routes/oauth.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin' => EnsureIsAdmin::class,
            'has_username' => EnsureHasUsername::class,
            'validate_oauth_client' => ValidateOAuthClient::class,
            'intercept_oauth_authorize' => InterceptOAuthAuthorize::class,
            'scopes' => CheckScopes::class,
            'scope' => CheckForAnyScope::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
