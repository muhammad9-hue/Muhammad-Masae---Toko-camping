<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $role = strtolower((string) $request->user()?->role);

        if (! $request->user() || $role !== 'admin') {
            abort(403, 'Akses khusus admin.');
        }

        return $next($request);
    }
}