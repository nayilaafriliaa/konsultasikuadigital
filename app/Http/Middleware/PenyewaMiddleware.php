<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class PenyewaMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (!session()->has('id_user') || session('role') !== 'penyewa') {
            return redirect()->route('auth.penyewa.login')
                ->with('error', 'Silakan login sebagai penyewa');
        }

        return $next($request);
    }
}