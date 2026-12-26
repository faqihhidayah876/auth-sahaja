<?php

use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/user', [UserController::class, 'show'])
    ->middleware(['auth:api', 'scope:openid', 'throttle:api-user'])
    ->name('api.user');

