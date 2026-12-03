<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PeriodePemilihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class PeriodeController extends Controller
{
    public function index()
    {
        $periodes = PeriodePemilihan::orderByDesc('tanggal_mulai')->get();

        return view('admin.periode.index', compact('periodes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_periode' => ['required', 'string', 'max:100'],
            'status' => ['required', Rule::in(['draft', 'aktif', 'selesai'])],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
        ]);

        DB::transaction(function () use ($validated) {
            if ($validated['status'] === 'aktif') {
                PeriodePemilihan::where('status', 'aktif')->update(['status' => 'selesai']);
            }

            PeriodePemilihan::create($validated);
        });

        return back()->with('success', 'Periode pemilihan berhasil dibuat.');
    }

    public function update(Request $request, PeriodePemilihan $periode)
    {
        $validated = $request->validate([
            'nama_periode' => ['required', 'string', 'max:100'],
            'status' => ['required', Rule::in(['draft', 'aktif', 'selesai'])],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
        ]);

        DB::transaction(function () use ($periode, $validated) {
            if ($validated['status'] === 'aktif') {
                PeriodePemilihan::where('id_periode', '!=', $periode->id_periode)
                    ->where('status', 'aktif')
                    ->update(['status' => 'selesai']);
            }

            $periode->update($validated);
        });

        return back()->with('success', 'Periode pemilihan berhasil diperbarui.');
    }

    public function toggleAktif(PeriodePemilihan $periode)
    {
        DB::transaction(function () use ($periode) {
            $newStatus = $periode->status === 'aktif' ? 'selesai' : 'aktif';

            if ($newStatus === 'aktif') {
                PeriodePemilihan::where('id_periode', '!=', $periode->id_periode)
                    ->where('status', 'aktif')
                    ->update(['status' => 'selesai']);
            }

            $periode->update(['status' => $newStatus]);
        });

        return back()->with('success', 'Status periode berhasil diperbarui.');
    }

    public function destroy(PeriodePemilihan $periode)
    {
        if ($periode->pencatatanSuara()->exists() || $periode->kandidat()->exists() || $periode->pemilih()->exists()) {
            return back()->withErrors(['periode' => 'Periode tidak dapat dihapus karena sudah memiliki data terkait.']);
        }

        $periode->delete();

        return back()->with('success', 'Periode berhasil dihapus.');
    }
}
