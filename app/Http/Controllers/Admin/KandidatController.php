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
    public $timestamps = false;

    public function index()
    {
        $periode = PeriodePemilihan::getAktif();
        $kandidats = Kandidat::with('periode')
            ->when($periode, fn ($q) => $q->where('id_periode', $periode->id_periode))
            ->orderBy('no_urut')
            ->get();

        $periodes = PeriodePemilihan::orderByDesc('tanggal_mulai')->get();

        return view('admin.kandidat.index', compact('kandidats', 'periodes', 'periode'));
    }

    public function create()
    {
        $periodes = PeriodePemilihan::orderByDesc('tanggal_mulai')->get();

        return view('admin.kandidat.form', compact('periodes'));
    }

    public function edit(Kandidat $kandidat)
    {
        $periodes = PeriodePemilihan::orderByDesc('tanggal_mulai')->get();

        return view('admin.kandidat.form', compact('kandidat', 'periodes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'id_periode' => ['required', 'exists:periode_pemilihan,id_periode'],
            'no_urut' => ['required', 'integer', 'min:1'],
            'nama_kandidat' => ['required', 'string', 'max:100'],
            'visi' => ['nullable', 'string'],
            'misi' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('kandidat', 'public');
        }

        Kandidat::create($validated);

        return redirect()->route('admin.kandidat.index')
            ->with('success', 'Calon berhasil ditambahkan.');
    }
        
    public function update(Request $request, Kandidat $kandidat)
    {
        $validated = $request->validate([
            'id_periode' => ['required', 'exists:periode_pemilihan,id_periode'],
            'no_urut' => [
                'required',
                'integer',
                'min:1',
                Rule::unique('kandidat')
                    ->ignore($kandidat->id)
                    ->where(fn ($q) => $q->where('id_periode', $request->id_periode)),
            ],
            'nama_kandidat' => ['required', 'string', 'max:100'],
            'visi' => ['nullable', 'string'],
            'misi' => ['nullable', 'string'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $lama = $kandidat->toArray();

        if ($request->hasFile('foto')) {
            if ($kandidat->foto) {
                Storage::disk('public')->delete($kandidat->foto);
            }

            $validated['foto'] = $request->file('foto')->store('kandidat', 'public');
        } else {
            unset($validated['foto']);
        }

        $kandidat->update($validated);

        return redirect()->route('admin.dashboard')
            ->with('success', 'Data kandidat berhasil diperbarui.');
    }

    public function destroy(Kandidat $kandidat)
    {
        if ($kandidat->foto) {
            Storage::disk('public')->delete($kandidat->foto);
        }

        $kandidat->delete();

        return redirect()->route('admin.dashboard')
            ->with('success', 'Kandidat berhasil dihapus.');
    }
}
