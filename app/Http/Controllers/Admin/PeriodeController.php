<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\PeriodePemilihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PeriodeController extends Controller
{
    public function index()
    {
        $periodes = PeriodePemilihan::orderByDesc('waktu_mulai')->get();

        return view('admin.periode.index', compact('periodes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_kegiatan' => ['required', 'string', 'max:150'],
            'waktu_mulai' => ['required', 'date'],
            'waktu_selesai' => ['required', 'date', 'after:waktu_mulai'],
            'status_aktif' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($validated, $request) {
            $aktif = $request->boolean('status_aktif');
            if ($aktif) {
                PeriodePemilihan::where('status_aktif', true)->update(['status_aktif' => false]);
            }

            $periode = PeriodePemilihan::create([
                'nama_kegiatan' => $validated['nama_kegiatan'],
                'waktu_mulai' => $validated['waktu_mulai'],
                'waktu_selesai' => $validated['waktu_selesai'],
                'status_aktif' => $aktif,
            ]);

            AuditLog::catat('CREATE', 'PERIODE', $periode->id, "Menambah periode: {$periode->nama_kegiatan}", null, $periode->toArray());
        });

        return back()->with('success', 'Periode pemilihan berhasil dibuat.');
    }

    public function update(Request $request, PeriodePemilihan $periode)
    {
        $validated = $request->validate([
            'nama_kegiatan' => ['required', 'string', 'max:150'],
            'waktu_mulai' => ['required', 'date'],
            'waktu_selesai' => ['required', 'date', 'after:waktu_mulai'],
            'status_aktif' => ['nullable', 'boolean'],
        ]);

        $lama = $periode->toArray();

        DB::transaction(function () use ($periode, $validated, $request, $lama) {
            $aktif = $request->boolean('status_aktif');
            if ($aktif) {
                PeriodePemilihan::where('id', '!=', $periode->id)->update(['status_aktif' => false]);
            }

            $periode->update([
                'nama_kegiatan' => $validated['nama_kegiatan'],
                'waktu_mulai' => $validated['waktu_mulai'],
                'waktu_selesai' => $validated['waktu_selesai'],
                'status_aktif' => $aktif,
            ]);

            AuditLog::catat('UPDATE', 'PERIODE', $periode->id, "Memperbarui periode: {$periode->nama_kegiatan}", $lama, $periode->fresh()->toArray());
        });

        return back()->with('success', 'Periode pemilihan berhasil diperbarui.');
    }

    public function toggleAktif(PeriodePemilihan $periode)
    {
        DB::transaction(function () use ($periode) {
            $newStatus = ! $periode->status_aktif;
            if ($newStatus) {
                PeriodePemilihan::where('id', '!=', $periode->id)->update(['status_aktif' => false]);
            }
            $periode->update(['status_aktif' => $newStatus]);

            AuditLog::catat('UPDATE', 'PERIODE', $periode->id, "Mengubah status aktif periode {$periode->nama_kegiatan} menjadi ".($newStatus ? 'AKTIF' : 'NONAKTIF'));
        });

        return back()->with('success', 'Status aktif periode diperbarui.');
    }

    public function destroy(PeriodePemilihan $periode)
    {
        if ($periode->suara()->exists() || $periode->kandidat()->exists()) {
            return back()->withErrors(['periode' => 'Periode tidak dapat dihapus karena sudah memiliki kandidat atau suara masuk.']);
        }

        $lama = $periode->toArray();
        $periode->delete();

        AuditLog::catat('DELETE', 'PERIODE', $lama['id'], "Menghapus periode: {$lama['nama_kegiatan']}", $lama, null);

        return back()->with('success', 'Periode berhasil dihapus.');
    }
}
