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
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Silakan masuk menggunakan NIK terlebih dahulu.'], 401);
            }

            return redirect()->route('login');
        }

        $pemilih->refresh();

        if ($pemilih->status_pilih === 'sudah') {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Anda sudah menggunakan hak suara Anda.'], 409);
            }

            return redirect()->route('beranda')
                ->with('info', 'Anda sudah menggunakan hak suara Anda.');
        }

        return $next($request);
    }
}
