<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AuditLogger;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Laravel\Passport\RefreshToken;
use Laravel\Passport\Token;

class UsersController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::query();

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('sahaja_email', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(20)->withQueryString();
        $adminCount = User::where('is_admin', true)->count();

        return view('admin.users.index', compact('users', 'adminCount'));
    }

    public function toggle(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $user->is_active = ! $user->is_active;
        $user->save();

        if (! $user->is_active) {
            $tokenIds = Token::where('user_id', $user->id)
                ->where('revoked', false)
                ->pluck('id');

            if ($tokenIds->isNotEmpty()) {
                Token::whereIn('id', $tokenIds)->update(['revoked' => true]);
                RefreshToken::whereIn('access_token_id', $tokenIds)->update(['revoked' => true]);
            }

            if (config('session.driver') === 'database') {
                DB::table(config('session.table', 'sessions'))
                    ->where('user_id', $user->id)
                    ->delete();
            }
        }

        AuditLogger::userToggled($user, $request->user());

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan dan seluruh token dicabut';

        return back()->with('success', "Pengguna '{$user->name}' berhasil {$status}.");
    }

    public function promote(Request $request, User $user): RedirectResponse
    {
        if ($user->is_admin) {
            return back()->with('info', "Pengguna '{$user->name}' sudah menjadi administrator.");
        }

        $user->is_admin = true;
        $user->save();

        AuditLogger::adminPromoted($user, $request->user());

        return back()->with('success', "Pengguna '{$user->name}' berhasil dipromosikan menjadi administrator.");
    }

    public function demote(Request $request, User $user): RedirectResponse
    {
        if (! $user->is_admin) {
            return back()->with('info', "Pengguna '{$user->name}' bukan administrator.");
        }

        $adminCount = User::where('is_admin', true)->count();
        if ($user->id === $request->user()->id && $adminCount <= 1) {
            return back()->with('error', 'Tidak dapat mencabut hak admin dari satu-satunya administrator aktif.');
        }

        $user->is_admin = false;
        $user->save();

        AuditLogger::adminDemoted($user, $request->user());

        return back()->with('success', "Hak administrator untuk '{$user->name}' berhasil dicabut.");
    }
}

