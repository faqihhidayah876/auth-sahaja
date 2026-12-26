<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OAuthAuditLog;
use App\Models\OAuthClient;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditLogsController extends Controller
{
    public function index(Request $request): View
    {
        $query = OAuthAuditLog::query()->with(['user', 'client']);

        if ($eventType = trim((string) $request->query('event_type', ''))) {
            $query->where('event_type', $eventType);
        }

        if ($clientId = $request->query('client_id')) {
            $query->where('client_id', $clientId);
        }

        if ($dateFrom = $request->query('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if ($dateTo = $request->query('date_to')) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        if ($search = trim((string) $request->query('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($uq) use ($search) {
                    $uq->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%");
                })->orWhereHas('client', function ($cq) use ($search) {
                    $cq->where('name', 'like', "%{$search}%");
                })->orWhere('ip_address', 'like', "%{$search}%");
            });
        }

        $logs = $query->latest()->paginate(30)->withQueryString();

        $eventTypes = [
            'login',
            'username_bound',
            'authorize_approved',
            'authorize_auto',
            'authorize_denied',
            'token_issued',
            'token_refreshed',
            'token_revoked',
            'client_created',
            'client_updated',
            'client_deleted',
            'client_toggled',
            'user_toggled',
            'admin_promoted',
            'admin_demoted',
        ];

        $clients = OAuthClient::orderBy('name')->get(['id', 'name']);

        return view('admin.audit-logs.index', compact('logs', 'eventTypes', 'clients'));
    }
}

