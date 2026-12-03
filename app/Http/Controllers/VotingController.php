<?php

namespace App\Http\Controllers;

use App\Models\Pemilih;
use App\Models\PencatatanSuara;
use App\Models\PeriodePemilihan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class VotingController extends Controller
{
    public function index(): RedirectResponse
    {
        return redirect()->route('beranda');
    }

    public function store(Request $request): JsonResponse|RedirectResponse
    {
        $periode = PeriodePemilihan::getAktif();

        if (! $periode || ! $periode->isSedangBerlangsung()) {
            $message = 'Waktu pemilihan tidak aktif atau sudah berakhir.';

            if ($request->expectsJson()) {
                return response()->json(['message' => $message], 422);
            }

            return back()->withErrors(['voting' => $message]);
        }

        $validated = $request->validate([
            'id_kandidat' => [
                'required',
                'integer',
                Rule::exists('kandidat', 'id'),
            ],
        ]);

        $idPemilih = auth('pemilih')->id();

        try {
            DB::transaction(function () use ($idPemilih, $periode, $validated) {
                $pemilih = Pemilih::where('id_pemilih', $idPemilih)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($pemilih->status_pilih === 'sudah') {
                    throw new \RuntimeException('Hak suara Anda sudah tercatat sebelumnya.');
                }

                PencatatanSuara::create([
                    'id_periode' => $periode->id_periode,
                    'id_kandidat' => $validated['id_kandidat'],
                    'id_pemilih' => $pemilih->id_pemilih,
                    'waktu_catat' => now(),
                ]);

                $pemilih->update([
                    'status_pilih' => 'sudah',
                ]);
            });
        } catch (\RuntimeException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 409);
            }

            return redirect()->route('beranda')->with('info', $e->getMessage());
        }

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Terima kasih! Suara Anda berhasil dicatat.',
                'voted_kandidat_id' => (int) $validated['id_kandidat'],
                'stats' => HomeController::buildVoteStats($periode),
            ]);
        }

        return redirect()->route('beranda')
            ->with('success', 'Terima kasih! Suara Anda berhasil dicatat.');
    }

    public function selesai(): RedirectResponse
    {
        return redirect()->route('beranda');
    }
}
