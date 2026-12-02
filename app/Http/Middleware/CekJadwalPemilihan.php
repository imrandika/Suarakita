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
            abort(403, 'Bilik suara sedang ditutup karena berada di luar jadwal pemilihan aktif.');
        }

        return $next($request);
    }
}
