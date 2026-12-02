<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kandidat;
use App\Models\Pemilih;
use App\Models\PeriodePemilihan;

class DashboardController extends Controller
{
    public function index()
    {
        $periode = PeriodePemilihan::getAktif();

        $totalDpt = Pemilih::count();
        $suaraMasuk = Pemilih::where('status_memilih', true)->count();
        $belumMemilih = $totalDpt - $suaraMasuk;
        $persentasePartisipasi = $totalDpt > 0 ? round(($suaraMasuk / $totalDpt) * 100, 2) : 0;

        $quickCount = $this->getQuickCountData($periode);

        return view('admin.dashboard', compact(
            'periode',
            'totalDpt',
            'suaraMasuk',
            'belumMemilih',
            'persentasePartisipasi',
            'quickCount'
        ));
    }

    public function quickCountJson()
    {
        $periode = PeriodePemilihan::getAktif();
        $totalDpt = Pemilih::count();
        $suaraMasuk = Pemilih::where('status_memilih', true)->count();

        return response()->json([
            'total_dpt' => $totalDpt,
            'suara_masuk' => $suaraMasuk,
            'belum_memilih' => $totalDpt - $suaraMasuk,
            'persentase_partisipasi' => $totalDpt > 0 ? round(($suaraMasuk / $totalDpt) * 100, 2) : 0,
            'kandidat' => $this->getQuickCountData($periode),
        ]);
    }

    private function getQuickCountData(?PeriodePemilihan $periode)
    {
        if (! $periode) {
            return collect();
        }

        return Kandidat::where('periode_id', $periode->id)
            ->withCount('suara')
            ->orderBy('nomor_urut')
            ->get()
            ->map(fn ($k) => [
                'id' => $k->id,
                'nomor_urut' => $k->nomor_urut,
                'nama_paslon' => $k->nama_wakil ? "{$k->nama_ketua} & {$k->nama_wakil}" : $k->nama_ketua,
                'total_suara' => $k->suara_count,
            ]);
    }
}
