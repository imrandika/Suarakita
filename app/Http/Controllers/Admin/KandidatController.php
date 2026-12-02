<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Kandidat;
use App\Models\PeriodePemilihan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class KandidatController extends Controller
{
    public function index()
    {
        $periode = PeriodePemilihan::getAktif();
        $kandidats = Kandidat::with('periode')
            ->when($periode, fn ($q) => $q->where('periode_id', $periode->id))
            ->orderBy('nomor_urut')
            ->get();

        $periodes = PeriodePemilihan::orderByDesc('waktu_mulai')->get();

        return view('admin.kandidat.index', compact('kandidats', 'periodes', 'periode'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'periode_id' => ['required', 'exists:periode_pemilihan,id'],
            'nomor_urut' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('kandidat')->where(fn ($q) => $q->where('periode_id', $request->periode_id)),
            ],
            'nama_ketua' => ['required', 'string', 'max:100'],
            'nama_wakil' => ['nullable', 'string', 'max:100'],
            'visi' => ['required', 'string'],
            'misi' => ['required', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('kandidat', 'public');
        }

        $kandidat = Kandidat::create($validated);

        AuditLog::catat('CREATE', 'KANDIDAT', $kandidat->id, "Menambah kandidat No. {$kandidat->nomor_urut}: {$kandidat->nama_ketua}", null, $kandidat->toArray());

        return back()->with('success', 'Kandidat berhasil ditambahkan.');
    }

    public function update(Request $request, Kandidat $kandidat)
    {
        $validated = $request->validate([
            'periode_id' => ['required', 'exists:periode_pemilihan,id'],
            'nomor_urut' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('kandidat')
                    ->ignore($kandidat->id)
                    ->where(fn ($q) => $q->where('periode_id', $request->periode_id)),
            ],
            'nama_ketua' => ['required', 'string', 'max:100'],
            'nama_wakil' => ['nullable', 'string', 'max:100'],
            'visi' => ['required', 'string'],
            'misi' => ['required', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $lama = $kandidat->toArray();

        if ($request->hasFile('foto')) {
            if ($kandidat->foto) {
                Storage::disk('public')->delete($kandidat->foto);
            }
            $validated['foto'] = $request->file('foto')->store('kandidat', 'public');
        }

        $kandidat->update($validated);

        AuditLog::catat('UPDATE', 'KANDIDAT', $kandidat->id, "Mengubah kandidat No. {$kandidat->nomor_urut}", $lama, $kandidat->fresh()->toArray());

        return back()->with('success', 'Data kandidat berhasil diperbarui.');
    }

    public function destroy(Kandidat $kandidat)
    {
        if ($kandidat->suara()->exists()) {
            return back()->withErrors(['kandidat' => 'Kandidat tidak dapat dihapus karena sudah memiliki perolehan suara.']);
        }

        $lama = $kandidat->toArray();

        if ($kandidat->foto) {
            Storage::disk('public')->delete($kandidat->foto);
        }

        $kandidat->delete();

        AuditLog::catat('DELETE', 'KANDIDAT', $lama['id'], "Menghapus kandidat No. {$lama['nomor_urut']}", $lama, null);

        return back()->with('success', 'Kandidat berhasil dihapus.');
    }
}
