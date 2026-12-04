<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Middleware untuk membatasi akses berdasarkan role.
     *
     * Contoh:
     * ->middleware('role:admin')
     * ->middleware('role:petugas')
     * ->middleware('role:admin,petugas')
     */
    public function handle(
        Request $request,
        Closure $next,
        ...$roles
    ): Response {
        $user = auth('user')->user();

        // Belum login
        if (!$user) {
            return redirect()->route('login.user');
        }

        // Role tidak sesuai
        if (!in_array($user->role, $roles, true)) {
            abort(403, 'Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}