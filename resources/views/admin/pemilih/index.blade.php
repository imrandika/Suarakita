<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pemilih (NIK) - SuaraKita</title>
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
                   class="px-4 py-2 rounded-lg text-slate-600 hover:bg-red-50 hover:text-red-700 text-sm font-semibold transition">
                    Periode
                </a>
                <a href="{{ route('admin.pemilih.index') }}"
                   class="px-4 py-2 rounded-lg bg-red-700 text-white text-sm font-semibold">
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
        <div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div>
                <span class="inline-block px-3.5 py-1 rounded-full bg-red-100 text-red-700 text-xs font-bold uppercase tracking-wider mb-2">
                    Daftar Pemilih Tetap
                </span>
                <h1 class="text-3xl font-extrabold text-slate-900">
                    Kelola Pemilih &amp; NIK
                </h1>
                <p class="text-slate-500 mt-1 text-sm">
                    Tambahkan NIK pemilih agar warga bisa login ke halaman pemilih menggunakan NIK mereka.
                </p>
            </div>

            @if ($periode)
                <div class="rounded-xl bg-white border border-red-100 px-4 py-2.5 text-xs">
                    <span class="text-slate-500">Periode Aktif:</span>
                    <span class="font-bold text-red-700 ml-1">{{ $periode->nama_periode }}</span>
                </div>
            @endif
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

        <!-- FORM TAMBAH NIK PEMILIH -->
        <section class="bg-white rounded-2xl shadow-sm border border-red-100 p-6 sm:p-8 mb-8">
            <h2 class="text-lg font-extrabold text-slate-900 mb-5">
                Tambah NIK Pemilih Baru
            </h2>

            <form action="{{ route('admin.pemilih.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-6 gap-4 items-end">
                @csrf

                <div class="lg:col-span-2">
                    <label for="id_periode" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                        Periode Pemilihan
                    </label>
                    <select id="id_periode"
                            name="id_periode"
                            required
                            class="w-full px-3.5 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-600">
                        <option value="">Pilih Periode</option>
                        @foreach ($periodes as $p)
                            <option value="{{ $p->id_periode }}"
                                {{ old('id_periode', $periode?->id_periode) == $p->id_periode ? 'selected' : '' }}>
                                {{ $p->nama_periode }} ({{ strtoupper($p->status) }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="nik" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                        NIK (16 Digit, Unik)
                    </label>
                    <input id="nik"
                           type="text"
                           name="nik"
                           value="{{ old('nik') }}"
                           inputmode="numeric"
                           maxlength="16"
                           minlength="16"
                           placeholder="3201010101010001"
                           required
                           class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-600">
                </div>

                <div>
                    <label for="nama_lengkap" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                        Nama Lengkap
                    </label>
                    <input id="nama_lengkap"
                           type="text"
                           name="nama_lengkap"
                           value="{{ old('nama_lengkap') }}"
                           placeholder="Nama warga"
                           required
                           maxlength="100"
                           class="w-full px-4 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-600">
                </div>

                <div>
                    <label for="alamat" class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                        Alamat / RT-RW
                    </label>
                    <div class="grid grid-cols-3 gap-2">
                        <input id="alamat"
                               type="text"
                               name="alamat"
                               value="{{ old('alamat') }}"
                               placeholder="Alamat"
                               maxlength="255"
                               class="col-span-2 w-full px-3 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-600">
                        <input type="text"
                               name="rt_rw"
                               value="{{ old('rt_rw') }}"
                               placeholder="01/01"
                               maxlength="10"
                               class="w-full px-2.5 py-2.5 border border-slate-300 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-red-600">
                    </div>
                </div>

                <div>
                    <button type="submit"
                            class="w-full px-5 py-2.5 rounded-xl bg-red-700 hover:bg-red-800 text-white text-sm font-semibold shadow-sm transition">
                        + Tambah NIK
                    </button>
                </div>
            </form>
        </section>

        <!-- FILTER & TABEL DPT -->
        <section class="bg-white rounded-2xl shadow-sm border border-red-100 overflow-hidden">
            <div class="px-6 py-4 border-b border-red-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <h2 class="text-base font-extrabold text-slate-900">
                    Daftar Pemilih Terdaftar
                </h2>

                <form action="{{ route('admin.pemilih.index') }}" method="GET" class="flex flex-wrap items-center gap-2">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari NIK / nama..."
                           class="px-3.5 py-2 border border-slate-300 rounded-lg text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-red-600">
                    <select name="id_periode"
                            class="px-3 py-2 border border-slate-300 rounded-lg text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-red-600">
                        <option value="">Semua Periode</option>
                        @foreach ($periodes as $p)
                            <option value="{{ $p->id_periode }}" {{ (string) request('id_periode') === (string) $p->id_periode ? 'selected' : '' }}>
                                {{ $p->nama_periode }}
                            </option>
                        @endforeach
                    </select>
                    <select name="status"
                            class="px-3 py-2 border border-slate-300 rounded-lg text-xs sm:text-sm focus:outline-none focus:ring-2 focus:ring-red-600">
                        <option value="">Semua Status</option>
                        <option value="belum" {{ request('status') === 'belum' ? 'selected' : '' }}>Belum Memilih</option>
                        <option value="sudah" {{ request('status') === 'sudah' ? 'selected' : '' }}>Sudah Memilih</option>
                    </select>
                    <button type="submit"
                            class="px-4 py-2 rounded-lg bg-slate-900 text-white text-xs sm:text-sm font-semibold hover:bg-slate-800 transition">
                        Filter
                    </button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-red-50/70 text-xs uppercase tracking-wider text-slate-600">
                        <tr>
                            <th class="px-6 py-3.5 font-bold">NIK</th>
                            <th class="px-6 py-3.5 font-bold">Nama Lengkap</th>
                            <th class="px-6 py-3.5 font-bold">Periode</th>
                            <th class="px-6 py-3.5 font-bold">Alamat / RT-RW</th>
                            <th class="px-6 py-3.5 font-bold">Status Pilih</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-red-50">
                        @forelse ($pemilihs as $item)
                            <tr class="hover:bg-red-50/30 transition">
                                <td class="px-6 py-4 font-mono font-bold text-slate-900">
                                    {{ $item->nik }}
                                </td>
                                <td class="px-6 py-4 font-semibold text-slate-800">
                                    {{ $item->nama_lengkap }}
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    {{ $item->periode?->nama_periode ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    {{ $item->alamat ?: '-' }}
                                    @if ($item->rt_rw)
                                        <span class="text-xs text-slate-400">({{ $item->rt_rw }})</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    @if ($item->status_pilih === 'sudah')
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                            Sudah Memilih
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                            Belum Memilih
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-slate-500">
                                    Belum ada data NIK pemilih terdaftar pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($pemilihs->hasPages())
                <div class="px-6 py-4 border-t border-red-100">
                    {{ $pemilihs->links() }}
                </div>
            @endif
        </section>
    </main>

    <script>
        document.getElementById('nik')?.addEventListener('input', (event) => {
            event.target.value = event.target.value.replace(/\D/g, '').slice(0, 16);
        });
    </script>
</body>
</html>
