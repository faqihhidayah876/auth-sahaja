<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureIsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->is_admin || ! $user->is_active) {
            abort(403, 'Akses ditolak. Halaman ini khusus administrator SAHAJA ID.');
        }

        return $next($request);
    }
}

