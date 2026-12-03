<?php

namespace App\Http\Controllers;

use App\Models\Kandidat;
use App\Models\Pemilih;
use App\Models\PencatatanSuara;
use App\Models\PeriodePemilihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class VotingController extends Controller
{
    public function index()
    {
        $periode = PeriodePemilihan::getAktif();
        $kandidat = Kandidat::where('id_periode', $periode->id_periode)
            ->orderBy('no_urut')
            ->get();

        return view('voting.index', compact('periode', 'kandidat'));
    }

    public function store(Request $request)
    {
        $periode = PeriodePemilihan::getAktif();

        if (! $periode || ! $periode->isSedangBerlangsung()) {
            return back()->withErrors(['voting' => 'Waktu pemilihan tidak aktif atau sudah berakhir.']);
        }

        $validated = $request->validate([
            'id_kandidat' => [
                'required',
                'integer',
                Rule::exists('kandidat', 'id')->where(fn ($q) => $q->where('id_periode', $periode->id_periode)),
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
            return redirect()->route('voting.selesai')->with('info', $e->getMessage());
        }

        return redirect()->route('voting.selesai')
            ->with('success', 'Terima kasih! Suara Anda berhasil dicatat.');
    }

    public function selesai()
    {
        /** @var Pemilih $pemilih */
        $pemilih = auth('pemilih')->user();

        if (! $pemilih->sudahMemilih()) {
            return redirect()->route('voting.index');
        }

        $buktiSuara = $pemilih->pencatatanSuara;

        return view('voting.selesai', compact('pemilih', 'buktiSuara'));
    }
}
