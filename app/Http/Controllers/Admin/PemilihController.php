<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pemilih;
use App\Models\PeriodePemilihan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PemilihController extends Controller
{
    public function index(Request $request)
    {
        $periode = PeriodePemilihan::getAktif();
        $query = Pemilih::with('periode');

        if ($request->filled('id_periode')) {
            $query->where('id_periode', $request->integer('id_periode'));
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nik', 'like', "%{$search}%")
                    ->orWhere('nama_lengkap', 'like', "%{$search}%")
                    ->orWhere('rt_rw', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            if (in_array($request->input('status'), ['belum', 'sudah'], true)) {
                $query->where('status_pilih', $request->input('status'));
            }
        }

        $pemilihs = $query->orderBy('nama_lengkap')->paginate(20)->withQueryString();
        $periodes = PeriodePemilihan::orderByDesc('tanggal_mulai')->get();
        $dptTerkunci = $periode ? $periode->status === 'selesai' : false;

        return view('admin.pemilih.index', compact('pemilihs', 'periodes', 'periode', 'dptTerkunci'));
    }

    public function store(Request $request)
    {
        $periode = PeriodePemilihan::find($request->id_periode) ?? PeriodePemilihan::getAktif();

        if ($periode && $periode->status === 'selesai') {
            return back()->withErrors(['dpt' => 'Penambahan DPT dikunci karena periode pemilihan sudah selesai.']);
        }

        $validated = $request->validate([
            'id_periode' => ['required', 'exists:periode_pemilihan,id_periode'],
            'nik' => [
                'required',
                'digits:16',
                Rule::unique('pemilih', 'nik'),
            ],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'rt_rw' => ['nullable', 'string', 'max:10'],
        ], [
            'nik.digits' => 'NIK harus terdiri dari tepat 16 digit angka.',
            'nik.unique' => 'NIK sudah terdaftar. Setiap NIK bersifat unik dan hanya bisa didaftarkan satu kali.',
        ]);

        $validated['status_pilih'] = 'belum';

        Pemilih::create($validated);

        return back()->with('success', 'Data pemilih berhasil ditambahkan ke DPT.');
    }

    public function update(Request $request, Pemilih $pemilih)
    {
        $validated = $request->validate([
            'id_periode' => ['required', 'exists:periode_pemilihan,id_periode'],
            'nik' => [
                'required',
                'digits:16',
                Rule::unique('pemilih', 'nik')->ignore($pemilih->id_pemilih, 'id_pemilih'),
            ],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'rt_rw' => ['nullable', 'string', 'max:10'],
        ], [
            'nik.digits' => 'NIK harus terdiri dari tepat 16 digit angka.',
            'nik.unique' => 'NIK sudah terdaftar. Setiap NIK bersifat unik dan hanya bisa didaftarkan satu kali.',
        ]);

        $pemilih->update($validated);

        return back()->with('success', 'Data pemilih berhasil diperbarui.');
    }

    public function destroy(Pemilih $pemilih)
    {
        $periode = $pemilih->periode;

        if ($periode && $periode->status === 'selesai') {
            return back()->withErrors(['dpt' => 'Penghapusan DPT dikunci karena periode pemilihan sudah selesai.']);
        }

        if ($pemilih->status_pilih === 'sudah') {
            return back()->withErrors(['dpt' => 'Pemilih yang sudah menggunakan hak suara tidak dapat dihapus.']);
        }

        $pemilih->delete();

        return back()->with('success', 'Data pemilih berhasil dihapus dari DPT.');
    }
}
