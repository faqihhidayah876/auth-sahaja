<?php

namespace App\Http\Controllers;

use App\Models\OAuthClient;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function index(): View
    {
        $connectedApps = OAuthClient::query()
            ->where('is_first_party', true)
            ->where('is_active', true)
            ->where('revoked', false)
            ->orderBy('name')
            ->get();

        return view('landing', compact('connectedApps'));
    }
}

