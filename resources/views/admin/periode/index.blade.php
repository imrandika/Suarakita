<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Periode Pemilihan - SuaraKita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(180deg, #fffafa 0%, #fef2f2 100%);
            min-height: 100vh;
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <header class="bg-white shadow-md border-b border-red-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex flex-wrap items-center justify-between gap-4">
            <a href="{{ route('admin.dashboard') }}" class="text-2xl font-extrabold tracking-tight">
                <span class="text-red-700">Suara</span><span class="text-slate-900">Kita</span>
                <p class="text-xs font-medium text-slate-500 tracking-normal">
                    Panel Administrator
                </p>
            </a>

            <nav class="flex flex-wrap items-center gap-2 sm:gap-3">
                <a href="{{ route('admin.dashboard') }}"
                   class="px-4 py-2 rounded-lg text-slate-600 hover:bg-red-50 hover:text-red-700 text-sm font-semibold transition">
                    Dashboard
                </a>
                <a href="{{ route('admin.periode.index') }}"
                   class="px-4 py-2 rounded-lg bg-red-700 text-white text-sm font-semibold">
                    Periode
                </a>
                <a href="{{ route('admin.pemilih.index') }}"
                   class="px-4 py-2 rounded-lg text-slate-600 hover:bg-red-50 hover:text-red-700 text-sm font-semibold transition">
                    Pemilih (NIK)
                </a>
                <a href="{{ route('admin.kandidat.index') }}"
                   class="px-4 py-2 rounded-lg text-slate-600 hover:bg-red-50 hover:text-red-700 text-sm font-semibold transition">
                    Edit Calon
                </a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="px-4 py-2 rounded-lg text-red-700 hover:bg-red-50 text-sm font-semibold transition">
                        Keluar
                    </button>
                </form>
            </nav>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-10">
        <div class="mb-8">
            <span class="inline-block px-3.5 py-1 rounded-full bg-red-100 text-red-700 text-xs font-bold uppercase tracking-wider mb-2">
                Manajemen Jadwal
            </span>
            <h1 class="text-3xl font-extrabold text-slate-900">
                Periode Pemilihan
            </h1>
            <p class="text-slate-500 mt-1 text-sm">
                Tambahkan atau aktifkan periode pemilihan agar pemilih dapat masuk menggunakan NIK.
            </p>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3.5 text-sm font-medium text-emerald-800">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-3.5 text-sm font-medium text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <!-- FORM TAMBAH PERIODE -->
        <section class="bg-white rounded-2xl shadow-sm border border-red-100 p-6 sm:p-8 mb-8">
            <h2 class="text-lg font-extrabold text-slate-900 mb-5">
                Tambah Periode Pemilihan Baru
            </h2>

            <form action="{{ route('admin.periode.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 items-end">
                @csrf

                <div>
                    <label for="nama_periode" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                        Nama Periode
                    </label>
                    <input id="nama_periode"
                           type="text"
                           name="nama_periode"
                           value="{{ old('nama_periode') }}"
                           placeholder="Contoh: Pemilihan Lurah 2026"
                           required
                           maxlength="100"
                           class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-600">
                </div>

                <div>
                    <label for="tanggal_mulai" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                        Tanggal Mulai
                    </label>
                    <input id="tanggal_mulai"
                           type="date"
                           name="tanggal_mulai"
                           value="{{ old('tanggal_mulai', now()->toDateString()) }}"
                           required
                           class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-600">
                </div>

                <div>
                    <label for="tanggal_selesai" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                        Tanggal Selesai
                    </label>
                    <input id="tanggal_selesai"
                           type="date"
                           name="tanggal_selesai"
                           value="{{ old('tanggal_selesai', now()->addDays(7)->toDateString()) }}"
                           required
                           class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-600">
                </div>

                <div class="flex gap-3 items-end">
                    <div class="flex-1">
                        <label for="status" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                            Status
                        </label>
                        <select id="status"
                                name="status"
                                required
                                class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-600">
                            <option value="aktif" {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="selesai" {{ old('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>

                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl bg-red-700 hover:bg-red-800 text-white text-sm font-semibold shadow-sm transition shrink-0">
                        + Tambah
                    </button>
                </div>
            </form>
        </section>

        <!-- DAFTAR PERIODE -->
        <section class="bg-white rounded-2xl shadow-sm border border-red-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-red-100 flex items-center justify-between">
                <h2 class="text-base font-extrabold text-slate-900">
                    Daftar Periode Pemilihan
                </h2>
                <span class="text-xs font-semibold text-slate-500">
                    Total: {{ $periodes->count() }} periode
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-red-50/70 text-xs uppercase tracking-wider text-slate-600">
                        <tr>
                            <th class="px-6 py-3.5 font-bold">Nama Periode</th>
                            <th class="px-6 py-3.5 font-bold">Tanggal Mulai</th>
                            <th class="px-6 py-3.5 font-bold">Tanggal Selesai</th>
                            <th class="px-6 py-3.5 font-bold">Status</th>
                            <th class="px-6 py-3.5 font-bold text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-red-50">
                        @forelse ($periodes as $item)
                            <tr class="hover:bg-red-50/30 transition">
                                <td class="px-6 py-4 font-bold text-slate-900">
                                    {{ $item->nama_periode }}
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    {{ $item->tanggal_mulai?->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    {{ $item->tanggal_selesai?->format('d M Y') }}
                                </td>
                                <td class="px-6 py-4">
                                    @if ($item->status === 'aktif')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                            Aktif
                                        </span>
                                    @elseif ($item->status === 'draft')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                            Draft
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-700">
                                            Selesai
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex items-center justify-end gap-2">
                                        <form action="{{ route('admin.periode.toggle', $item) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold border {{ $item->status === 'aktif' ? 'border-amber-300 text-amber-800 hover:bg-amber-50' : 'border-emerald-300 text-emerald-800 hover:bg-emerald-50' }} transition">
                                                {{ $item->status === 'aktif' ? 'Selesaikan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.periode.destroy', $item) }}"
                                              method="POST"
                                              onsubmit="return confirm('Hapus periode ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="px-3 py-1.5 rounded-lg text-xs font-semibold border border-red-200 text-red-700 hover:bg-red-50 transition">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-slate-500">
                                    Belum ada periode pemilihan. Silakan tambahkan menggunakan form di atas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

</body>
</html>
