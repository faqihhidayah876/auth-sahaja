<?php

use App\Http\Controllers\OAuth\RevokeController;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Controllers\AccessTokenController;
use Laravel\Passport\Http\Controllers\ApproveAuthorizationController;
use Laravel\Passport\Http\Controllers\AuthorizationController;
use Laravel\Passport\Http\Controllers\DenyAuthorizationController;
use Laravel\Passport\Http\Controllers\TransientTokenController;

Route::post('/token', [AccessTokenController::class, 'issueToken'])
    ->middleware(['throttle:oauth-token', 'validate_oauth_client'])
    ->name('token');

Route::post('/revoke', [RevokeController::class, 'revoke'])
    ->middleware(['throttle:oauth-token'])
    ->name('revoke');

Route::get('/authorize', [AuthorizationController::class, 'authorize'])
    ->middleware(['web', 'throttle:auth-flow', 'validate_oauth_client', 'intercept_oauth_authorize'])
    ->name('authorizations.authorize');

$guard = config('passport.guard', 'web');

Route::middleware(['web', $guard ? 'auth:'.$guard : 'auth'])->group(function () {
    Route::post('/token/refresh', [TransientTokenController::class, 'refresh'])
        ->name('token.refresh');

    Route::post('/authorize', [ApproveAuthorizationController::class, 'approve'])
        ->middleware(['validate_oauth_client'])
        ->name('authorizations.approve');

    Route::delete('/authorize', [DenyAuthorizationController::class, 'deny'])
        ->middleware(['validate_oauth_client'])
        ->name('authorizations.deny');
});

