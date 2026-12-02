<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekBelumMemilih
{
    public function handle(Request $request, Closure $next): Response
    {
        $pemilih = auth('pemilih')->user();

        if (! $pemilih) {
            return redirect()->route('login');
        }

        // Refresh dari database untuk mencegah bypass via cache session
        $pemilih->refresh();

        if ($pemilih->status_memilih) {
            return redirect()->route('voting.selesai')
                ->with('info', 'Anda sudah menggunakan hak suara Anda.');
        }

        return $next($request);
    }
}
