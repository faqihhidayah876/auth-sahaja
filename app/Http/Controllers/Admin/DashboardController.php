<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OAuthAuditLog;
use App\Models\OAuthClient;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Laravel\Passport\Token;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalUsers = User::count();
        $activeClients = OAuthClient::where('is_active', true)->where('revoked', false)->count();
        $loginsToday = OAuthAuditLog::where('event_type', 'login')
            ->whereDate('created_at', today())
            ->count();

        $activeTokens = Token::query()
            ->where('revoked', false)
            ->where(function ($query) {
                $query->whereNull('expires_at')
                    ->orWhere('expires_at', '>', now());
            })
            ->count();

        $topClients = OAuthClient::query()
            ->select('oauth_clients.*')
            ->withCount(['tokens as active_tokens_count' => function ($query) {
                $query->where('revoked', false)
                    ->where(function ($q) {
                        $q->whereNull('expires_at')
                            ->orWhere('expires_at', '>', now());
                    });
            }])
            ->orderByDesc('active_tokens_count')
            ->limit(5)
            ->get();

        // 14-day login trend
        $startDate = now()->subDays(13)->startOfDay();
        $dailyCounts = OAuthAuditLog::query()
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as total'))
            ->where('event_type', 'login')
            ->where('created_at', '>=', $startDate)
            ->groupBy('date')
            ->pluck('total', 'date');

        $chartLabels = [];
        $chartData = [];
        for ($i = 13; $i >= 0; $i--) {
            $day = Carbon::today()->subDays($i);
            $dateKey = $day->format('Y-m-d');
            $chartLabels[] = $day->format('d M');
            $chartData[] = (int) ($dailyCounts[$dateKey] ?? 0);
        }

        $recentLogs = OAuthAuditLog::query()
            ->with(['user', 'client'])
            ->latest()
            ->limit(10)
            ->get();

        return view('admin.dashboard', [
            'stats' => [
                'total_users' => $totalUsers,
                'active_clients' => $activeClients,
                'logins_today' => $loginsToday,
                'active_tokens' => $activeTokens,
                'top_client' => $topClients->first(),
            ],
            'topClients' => $topClients,
            'chartLabels' => $chartLabels,
            'chartData' => $chartData,
            'recentLogs' => $recentLogs,
        ]);
    }
}

