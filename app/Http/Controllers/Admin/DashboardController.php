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
        $suaraMasuk = Pemilih::where('status_pilih', true)->count();
        $belumMemilih = $totalDpt - $suaraMasuk;

        $persentasePartisipasi = $totalDpt > 0
            ? round(($suaraMasuk / $totalDpt) * 100, 2)
            : 0;

        // Mengambil semua kandidat, termasuk dari periode draft
        $kandidat = Kandidat::orderBy('no_urut')->get();

        $quickCount = $this->getQuickCountData($periode);

        return view('admin.dashboard', compact(
            'periode',
            'totalDpt',
            'suaraMasuk',
            'belumMemilih',
            'persentasePartisipasi',
            'quickCount',
            'kandidat'
        ));
    }

    public function quickCountJson()
    {
        $periode = PeriodePemilihan::getAktif();

        $totalDpt = Pemilih::count();
        $suaraMasuk = Pemilih::where('status_pilih', true)->count();

        return response()->json([
            'total_dpt' => $totalDpt,
            'suara_masuk' => $suaraMasuk,
            'belum_memilih' => $totalDpt - $suaraMasuk,
            'persentase_partisipasi' => $totalDpt > 0
                ? round(($suaraMasuk / $totalDpt) * 100, 2)
                : 0,
            'kandidat' => $this->getQuickCountData($periode),
        ]);
    }

    private function getQuickCountData(?PeriodePemilihan $periode)
    {
        if (! $periode) {
            return collect();
        }

        return Kandidat::where('id_periode', $periode->id_periode)
            ->orderBy('no_urut')
            ->get()
            ->map(fn ($k) => [
                'id' => $k->id,
                'nomor_urut' => $k->no_urut,
                'nama_kandidat' => $k->nama_kandidat,
                'total_suara' => 0,
            ]);
    }
}
