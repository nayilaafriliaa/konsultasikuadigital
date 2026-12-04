<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MiddlewareMasyarakat
{
    /**
     * Middleware khusus untuk masyarakat.
     */
    public function handle(
        Request $request,
        Closure $next
    ): Response {
        if (!auth('masyarakat')->check()) {
            return redirect()->route('login.masyarakat');
        }

        return $next($request);
    }
}