<?php

namespace App\Http\Controllers;

use App\Models\Kandidat;
use App\Models\Pemilih;
use App\Models\PeriodePemilihan;
use App\Models\Suara;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class VotingController extends Controller
{
    public function index()
    {
        $periode = PeriodePemilihan::getAktif();
        $kandidat = Kandidat::where('periode_id', $periode->id)
            ->orderBy('nomor_urut')
            ->get();

        return view('voting.index', compact('periode', 'kandidat'));
    }

    public function store(Request $request)
    {
        $periode = PeriodePemilihan::getAktif();

        // SEC-04: Validasi jadwal langsung di server
        if (! $periode || ! $periode->isSedangBerlangsung()) {
            return back()->withErrors(['voting' => 'Waktu pemilihan tidak aktif atau sudah berakhir.']);
        }

        // SEC-02: Pastikan kandidat_id valid dan milik periode aktif
        $validated = $request->validate([
            'kandidat_id' => [
                'required',
                'integer',
                Rule::exists('kandidat', 'id')->where(fn ($q) => $q->where('periode_id', $periode->id)),
            ],
        ]);

        $pemilihId = auth('pemilih')->id();

        try {
            // SEC-01 & SEC-06: Transaksi atomik + pessimistic row lock mencegah suara ganda
            DB::transaction(function () use ($pemilihId, $periode, $validated) {
                $pemilih = Pemilih::where('id', $pemilihId)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($pemilih->status_memilih) {
                    throw new \RuntimeException('Hak suara Anda sudah tercatat sebelumnya.');
                }

                // Simpan suara ANONIM tanpa pemilih_id
                Suara::create([
                    'periode_id' => $periode->id,
                    'kandidat_id' => $validated['kandidat_id'],
                ]);

                // Tandai pemilih sudah menggunakan hak suara
                $pemilih->update([
                    'status_memilih' => true,
                    'waktu_memilih' => now(),
                ]);
            });
        } catch (\RuntimeException $e) {
            return redirect()->route('voting.selesai')->with('info', $e->getMessage());
        }

        // Pola Post-Redirect-Get (PRG)
        return redirect()->route('voting.selesai')
            ->with('success', 'Terima kasih! Suara Anda telah berhasil direkam secara rahasia.');
    }

    public function selesai()
    {
        $pemilih = auth('pemilih')->user();

        if (! $pemilih->status_memilih) {
            return redirect()->route('voting.index');
        }

        return view('voting.selesai', compact('pemilih'));
    }
}
