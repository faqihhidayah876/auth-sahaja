<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function show(Request $request): JsonResponse
    {
        $user = $request->user();

        if (! $user || ! $user->is_active) {
            return response()->json(['message' => 'Unauthenticated.'], 401);
        }

        return response()->json([
            'id' => $user->id,
            'name' => $user->name,
            'username' => $user->username,
            'sahaja_email' => $user->sahaja_email,
            'email' => $user->email,
            'avatar' => $user->avatar,
            'email_verified' => (bool) $user->email_verified,
            'is_admin' => (bool) $user->is_admin,
        ]);
    }
}

