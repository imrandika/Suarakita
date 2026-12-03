<?php

namespace App\Http\Middleware;

use App\Models\Pemilih;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekBelumMemilih
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Pemilih|null $pemilih */
        $pemilih = auth('pemilih')->user();

        if (! $pemilih) {
            return redirect()->route('login');
        }

        $pemilih->refresh();

        if ($pemilih->status_pilih === 'sudah') {
            return redirect()->route('voting.selesai')
                ->with('info', 'Anda sudah menggunakan hak suara Anda.');
        }

        return $next($request);
    }
}
