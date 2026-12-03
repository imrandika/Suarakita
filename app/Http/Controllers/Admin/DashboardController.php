<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Kandidat;
use App\Models\Pemilih;
use App\Models\PencatatanSuara;
use App\Models\PeriodePemilihan;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $periode = PeriodePemilihan::getAktif();

        $totalDpt = Pemilih::count();
        $suaraMasuk = PencatatanSuara::distinct('id_pemilih')->count('id_pemilih');
        $belumMemilih = max(0, $totalDpt - $suaraMasuk);

        $persentasePartisipasi = $totalDpt > 0
            ? round(($suaraMasuk / $totalDpt) * 100, 2)
            : 0;

        // Mengambil semua kandidat, termasuk dari periode draft
        $kandidat = Kandidat::orderBy('no_urut')->get();

        $quickCount = $this->getQuickCountData();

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

    public function quickCountJson(): JsonResponse
    {
        $totalDpt = Pemilih::count();
        $suaraMasuk = PencatatanSuara::distinct('id_pemilih')->count('id_pemilih');

        return response()->json([
            'total_dpt' => $totalDpt,
            'suara_masuk' => $suaraMasuk,
            'belum_memilih' => max(0, $totalDpt - $suaraMasuk),
            'persentase_partisipasi' => $totalDpt > 0
                ? round(($suaraMasuk / $totalDpt) * 100, 2)
                : 0,
            'kandidat' => $this->getQuickCountData(),
        ]);
    }

    private function getQuickCountData(): Collection
    {
        return Kandidat::withCount('pencatatanSuara')
            ->orderBy('no_urut')
            ->get()
            ->map(fn ($k) => [
                'id' => $k->id,
                'no_urut' => $k->no_urut,
                'nama_kandidat' => $k->nama_kandidat,
                'total_suara' => $k->pencatatan_suara_count,
            ]);
    }
}
