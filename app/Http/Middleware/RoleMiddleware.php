<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        // 🔒 Khusus ADMIN & PETUGAS (auth)
        if (!Auth::check()) {
            return redirect()->route('login.user');
        }

        $user = Auth::user();

        if (!$user || !isset($user->role)) {
            abort(403);
        }

        // Normalisasi role
        $userRole = strtolower(trim($user->role));
        $roles = array_map(fn ($r) => strtolower(trim($r)), $roles);

        if (!in_array($userRole, $roles)) {
            abort(403, 'Anda tidak punya akses');
        }

        return $next($request);
    }
}