<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Laravel\Passport\RefreshToken;
use Laravel\Passport\Token;

class SessionsController extends Controller
{
    public function index(Request $request): View
    {
        $tokens = Token::query()
            ->with('client')
            ->where('user_id', $request->user()->id)
            ->where('revoked', false)
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->latest('created_at')
            ->paginate(15);

        return view('dashboard.sessions', compact('tokens'));
    }

    public function revoke(Request $request, string $id): RedirectResponse
    {
        $user = $request->user();

        $token = Token::query()
            ->where('id', $id)
            ->where('user_id', $user->id)
            ->firstOrFail();

        $token->revoke();
        RefreshToken::where('access_token_id', $token->id)->update(['revoked' => true]);

        AuditLogger::tokenRevoked($user->id, $token->client_id, [
            'token_id' => $token->id,
            'source' => 'user_dashboard',
        ]);

        return back()->with('success', 'Akses aplikasi berhasil dicabut.');
    }

    public function revokeAll(Request $request): RedirectResponse
    {
        $user = $request->user();

        $tokenIds = Token::query()
            ->where('user_id', $user->id)
            ->where('revoked', false)
            ->pluck('id');

        if ($tokenIds->isNotEmpty()) {
            Token::whereIn('id', $tokenIds)->update(['revoked' => true]);
            RefreshToken::whereIn('access_token_id', $tokenIds)->update(['revoked' => true]);

            AuditLogger::tokenRevoked($user->id, null, [
                'revoked_count' => $tokenIds->count(),
                'source' => 'user_revoke_all',
            ]);
        }

        // Also clear other database sessions for this user if session driver is database
        if (config('session.driver') === 'database') {
            DB::table(config('session.table', 'sessions'))
                ->where('user_id', $user->id)
                ->where('id', '!=', $request->session()->getId())
                ->delete();
        }

        return back()->with('success', 'Semua akses aplikasi dan sesi perangkat lain berhasil dicabut.');
    }
}

