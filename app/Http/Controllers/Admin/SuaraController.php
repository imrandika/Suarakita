<?php

namespace App\Http\Controllers\Admin;

use App\Exports\RekapSuaraExport;
use App\Http\Controllers\Controller;
use App\Models\Kandidat;
use App\Models\Pemilih;
use App\Models\PeriodePemilihan;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class SuaraController extends Controller
{
    public function index()
    {
        $data = $this->buildRekapData();

        return view('admin.suara.index', $data);
    }

    public function exportPdf()
    {
        $data = $this->buildRekapData();

        if (! $data['periode'] || now()->lessThan($data['periode']->waktu_selesai)) {
            return back()->withErrors(['export' => 'Berita acara resmi hanya dapat diunduh setelah waktu pemilihan berakhir.']);
        }

        $pdf = Pdf::loadView('admin.suara.berita-acara-pdf', $data);

        return $pdf->download('berita-acara-pemilu-raya.pdf');
    }

    public function exportExcel()
    {
        $data = $this->buildRekapData();

        if (! $data['periode'] || now()->lessThan($data['periode']->waktu_selesai)) {
            return back()->withErrors(['export' => 'Rekap Excel resmi hanya dapat diunduh setelah waktu pemilihan berakhir.']);
        }

        return Excel::download(new RekapSuaraExport($data), 'rekap-suara-pemilu-raya.xlsx');
    }

    private function buildRekapData(): array
    {
        $periode = PeriodePemilihan::getAktif() ?? PeriodePemilihan::latest('waktu_selesai')->first();

        $totalDpt = Pemilih::count();
        $suaraMasuk = Pemilih::where('status_memilih', true)->count();
        $belumMemilih = $totalDpt - $suaraMasuk;

        $hasilKandidat = $periode
            ? Kandidat::where('periode_id', $periode->id)
                ->withCount('suara')
                ->orderBy('nomor_urut')
                ->get()
            : collect();

        return compact('periode', 'totalDpt', 'suaraMasuk', 'belumMemilih', 'hasilKandidat');
    }
}
