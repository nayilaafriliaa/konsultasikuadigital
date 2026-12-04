<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StatusMasyarakatMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $masyarakat = auth('masyarakat')->user();

        if (!$masyarakat || $masyarakat->status !== 'disetujui') {
            return redirect()
                ->route('login.masyarakat')
                ->with('error', 'Akun Anda belum disetujui.');
        }

        return $next($request);
    }
}
