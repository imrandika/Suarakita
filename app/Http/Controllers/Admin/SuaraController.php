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

        if (! $data['periode'] || now()->lessThanOrEqualTo($data['periode']->tanggal_selesai->endOfDay())) {
            return back()->withErrors(['export' => 'Berita acara resmi hanya dapat diunduh setelah tanggal pemilihan berakhir.']);
        }

        $pdf = Pdf::loadView('admin.suara.berita-acara-pdf', $data);

        return $pdf->download('berita-acara-suarakita.pdf');
    }

    public function exportExcel()
    {
        $data = $this->buildRekapData();

        if (! $data['periode'] || now()->lessThanOrEqualTo($data['periode']->tanggal_selesai->endOfDay())) {
            return back()->withErrors(['export' => 'Rekap Excel resmi hanya dapat diunduh setelah tanggal pemilihan berakhir.']);
        }

        return Excel::download(new RekapSuaraExport($data), 'rekap-suara-suarakita.xlsx');
    }

    private function buildRekapData(): array
    {
        $periode = PeriodePemilihan::getAktif() ?? PeriodePemilihan::latest('tanggal_selesai')->first();

        $totalDpt = $periode ? Pemilih::where('id_periode', $periode->id_periode)->count() : 0;
        $suaraMasuk = $periode ? Pemilih::where('id_periode', $periode->id_periode)->where('status_pilih', 'sudah')->count() : 0;
        $belumMemilih = $totalDpt - $suaraMasuk;

        $hasilKandidat = $periode
            ? Kandidat::where('id_periode', $periode->id_periode)
                ->withCount('pencatatanSuara')
                ->orderBy('no_urut')
                ->get()
            : collect();

        return compact('periode', 'totalDpt', 'suaraMasuk', 'belumMemilih', 'hasilKandidat');
    }
}
