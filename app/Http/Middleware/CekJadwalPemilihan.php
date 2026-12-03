<?php

namespace App\Http\Middleware;

use App\Models\PeriodePemilihan;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekJadwalPemilihan
{
    public function handle(Request $request, Closure $next): Response
    {
        $periode = PeriodePemilihan::getAktif();

        if (! $periode || ! $periode->isSedangBerlangsung()) {
            $message = 'Bilik suara sedang ditutup karena berada di luar jadwal pemilihan aktif.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 403);
            }

            abort(403, $message);
        }

        return $next($request);
    }
}
