<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = auth('web')->user();

        if (! $user || $user->role !== 'admin') {
            return redirect()->route('login')->withErrors([
                'login' => 'Akses ditolak. Silakan login sebagai Panitia/Admin.',
            ]);
        }

        return $next($request);
    }
}
