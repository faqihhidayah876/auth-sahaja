<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Laravel\Passport\Token;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $activeTokens = Token::query()
            ->with('client')
            ->where('user_id', $user->id)
            ->where('revoked', false)
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->latest('created_at')
            ->get();

        $connectedClients = $activeTokens->groupBy('client_id')->map(function ($tokens) {
            $first = $tokens->first();

            return [
                'client' => $first->client,
                'token_count' => $tokens->count(),
                'latest_token' => $first,
                'scopes' => $tokens->pluck('scopes')->flatten()->unique()->values()->all(),
            ];
        })->values();

        return view('dashboard.index', [
            'user' => $user,
            'connectedClients' => $connectedClients,
            'activeTokenCount' => $activeTokens->count(),
        ]);
    }
}

