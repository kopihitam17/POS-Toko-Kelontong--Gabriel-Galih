<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (auth()->check() && auth()->user()->role === $role) {
            return $next($request);
        }

        \Log::debug('Akses ditolak oleh RoleMiddleware', [
            'user' => auth()->user(),
            'required_role' => $role,
        ]);

        abort(403, 'Anda tidak memiliki akses ke halaman ini.');
    }
}
