<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Pemilih;
use App\Models\PeriodePemilihan;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PemilihController extends Controller
{
    public function index(Request $request)
    {
        $query = Pemilih::query();

        // FR-15: Pencarian berdasarkan NIM atau Nama
        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('nim', 'like', "%{$search}%")
                    ->orWhere('nama_lengkap', 'like', "%{$search}%");
            });
        }

        // FR-15: Filter status memilih (sudah / belum)
        if ($request->filled('status')) {
            if ($request->input('status') === 'sudah') {
                $query->where('status_memilih', true);
            } elseif ($request->input('status') === 'belum') {
                $query->where('status_memilih', false);
            }
        }

        $pemilihs = $query->orderBy('nim')->paginate(20)->withQueryString();
        $periode = PeriodePemilihan::getAktif();
        $dptTerkunci = $periode ? $periode->isSudahMulai() : false;

        return view('admin.pemilih.index', compact('pemilihs', 'dptTerkunci'));
    }

    public function store(Request $request)
    {
        $periode = PeriodePemilihan::getAktif();

        // SEC-05: Kunci penambahan DPT setelah waktu_mulai berjalan
        if ($periode && $periode->isSudahMulai()) {
            return back()->withErrors(['dpt' => 'Penambahan DPT dikunci otomatis karena pemilihan sudah dimulai.']);
        }

        $validated = $request->validate([
            'nim' => ['required', 'string', 'max:20', 'unique:pemilih,nim'],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:pemilih,email'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $validated['periode_id'] = $periode?->id;

        $pemilih = Pemilih::create($validated);

        AuditLog::catat(
            'CREATE',
            'DPT',
            $pemilih->id,
            "Menambah DPT: {$pemilih->nim} - {$pemilih->nama_lengkap}",
            null,
            $pemilih->only(['id', 'nim', 'nama_lengkap', 'email'])
        );

        return back()->with('success', 'Data pemilih berhasil ditambahkan ke DPT.');
    }

    public function update(Request $request, Pemilih $pemilih)
    {
        $validated = $request->validate([
            'nim' => ['required', 'string', 'max:20', Rule::unique('pemilih', 'nim')->ignore($pemilih->id)],
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', Rule::unique('pemilih', 'email')->ignore($pemilih->id)],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $lama = $pemilih->only(['id', 'nim', 'nama_lengkap', 'email']);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $pemilih->update($validated);

        AuditLog::catat(
            'UPDATE',
            'DPT',
            $pemilih->id,
            "Mengubah DPT: {$pemilih->nim} - {$pemilih->nama_lengkap}",
            $lama,
            $pemilih->only(['id', 'nim', 'nama_lengkap', 'email'])
        );

        return back()->with('success', 'Data pemilih berhasil diperbarui.');
    }

    public function destroy(Pemilih $pemilih)
    {
        $periode = PeriodePemilihan::getAktif();

        // SEC-05: Kunci penghapusan DPT setelah waktu_mulai berjalan
        if ($periode && $periode->isSudahMulai()) {
            return back()->withErrors(['dpt' => 'Penghapusan DPT dikunci otomatis karena pemilihan sudah dimulai.']);
        }

        if ($pemilih->status_memilih) {
            return back()->withErrors(['dpt' => 'Pemilih yang sudah menggunakan hak suara tidak dapat dihapus.']);
        }

        $lama = $pemilih->only(['id', 'nim', 'nama_lengkap', 'email']);
        $pemilih->delete();

        AuditLog::catat(
            'DELETE',
            'DPT',
            $lama['id'],
            "Menghapus DPT: {$lama['nim']} - {$lama['nama_lengkap']}",
            $lama,
            null
        );

        return back()->with('success', 'Data pemilih berhasil dihapus dari DPT.');
    }
}
