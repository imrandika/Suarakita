<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SuaraKita - Dashboard Admin</title>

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

        .paslon-card {
            transition: all 0.4s ease;
        }

        .paslon-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 35px rgba(127, 29, 29, 0.18);
        }

        .paslon-photo {
            transition: transform 0.6s ease;
        }

        .paslon-card:hover .paslon-photo {
            transform: scale(1.08);
        }

        .paslon-overlay {
            opacity: 0;
            visibility: hidden;
            transition: all 0.4s ease;
        }

        .paslon-card:hover .paslon-overlay {
            opacity: 1;
            visibility: visible;
        }
    </style>
</head>

<body>

    <!-- NAVBAR -->
    <header class="bg-white shadow-md border-b border-red-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex flex-wrap items-center justify-between gap-4">

            <!-- LOGO -->
            <a href="{{ route('admin.dashboard') }}" class="text-2xl font-extrabold tracking-tight">
                <span class="text-red-700">Suara</span><span class="text-slate-900">Kita</span>
                <p class="text-xs font-medium text-slate-500 tracking-normal">
                    Panel Administrator
                </p>
            </a>

            <!-- MENU -->
            <nav class="flex flex-wrap items-center gap-2 sm:gap-3">

                <a href="{{ route('admin.dashboard') }}"
                   class="px-4 py-2 rounded-lg bg-red-700 text-white text-sm font-semibold">
                    Dashboard
                </a>

                <a href="{{ route('admin.periode.index') }}"
                   class="px-4 py-2 rounded-lg text-slate-600 hover:bg-red-50 hover:text-red-700 text-sm font-semibold transition">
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


    <!-- KONTEN DASHBOARD -->
    <main class="max-w-7xl mx-auto px-6 py-10">

        <!-- JUDUL -->
        <div class="mb-10 text-center">
            <span class="inline-block px-4 py-1.5 rounded-full bg-red-100 text-red-700 text-xs font-bold uppercase tracking-wider mb-3">
                Panel Administrator
            </span>

            <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900">
                Dashboard Pemilihan lurah
            </h1>

            <p class="text-slate-500 mt-3 text-sm md:text-base">
                Kelola jadwal periode pemilihan, data NIK pemilih, dan calon lurah yang terdaftar.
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

        <!-- RINGKASAN STATUS & AKSI CEPAT -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-9">
            <div class="bg-white rounded-2xl shadow-sm border border-red-100 p-6 flex items-center justify-between">
                <div>
                    <p class="text-sm text-slate-500 font-medium">
                        Jumlah Calon
                    </p>
                    <h2 class="text-3xl font-extrabold text-red-700 mt-1">
                        {{ $kandidat->count() }}
                    </h2>
                    <p class="text-xs text-slate-400 mt-1">
                        calon terdaftar
                    </p>
                </div>

                <div class="w-14 h-14 rounded-2xl bg-red-50 flex items-center justify-center">
                    <svg class="w-8 h-8 text-red-700" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M14 3.13a4 4 0 010 7.75M14 11a4 4 0 100-8 4 4 0 000 8zM10 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                </div>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-red-100 p-6 flex flex-col justify-between gap-3">
                <div>
                    <p class="text-sm text-slate-500 font-medium">
                        Periode Pemilihan Aktif
                    </p>
                    <h2 class="text-lg font-extrabold text-slate-900 mt-1">
                        {{ $periode?->nama_periode ?? 'Belum Ada Periode Aktif' }}
                    </h2>
                    @if ($periode)
                        <p class="text-xs text-slate-500 mt-1">
                            {{ $periode->tanggal_mulai?->format('d M Y') }} – {{ $periode->tanggal_selesai?->format('d M Y') }}
                        </p>
                    @endif
                </div>
                <a href="{{ route('admin.periode.index') }}"
                   class="inline-flex items-center justify-center px-4 py-2 rounded-lg bg-red-700 hover:bg-red-800 text-white text-xs font-semibold transition">
                    + Tambah / Kelola Periode
                </a>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-red-100 p-6 flex flex-col justify-between gap-3">
                <div>
                    <p class="text-sm text-slate-500 font-medium">
                        Total Pemilih (DPT)
                    </p>
                    <h2 class="text-3xl font-extrabold text-red-700 mt-1">
                        {{ $totalDpt }}
                    </h2>
                    <p class="text-xs text-slate-400 mt-1">
                        {{ $suaraMasuk }} sudah memilih &middot; {{ $belumMemilih }} belum memilih
                    </p>
                </div>
                <a href="{{ route('admin.pemilih.index') }}"
                   class="inline-flex items-center justify-center px-4 py-2 rounded-lg border border-red-700 text-red-700 hover:bg-red-50 text-xs font-semibold transition">
                    + Tambah NIK Pemilih
                </a>
            </div>
        </div>


        <!-- DAFTAR PASLON -->
        <div class="flex items-center justify-between mb-6">
            <div>
                <h2 class="text-xl font-extrabold text-slate-900">
                    Daftar Calon
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Arahkan kursor ke foto untuk melihat visi dan misi.
                </p>
            </div>
        </div>


        <!-- GRID PASLON -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7 max-w-5xl mx-auto">

            @forelse ($kandidat as $paslon)

                <div class="paslon-card relative bg-white rounded-2xl overflow-hidden border border-red-100 shadow-md">

                    <!-- FOTO PASLON -->
                    <div class="relative h-[460px] overflow-hidden bg-red-50">

                        @if ($paslon->foto)
                            <img
                                src="{{ asset('storage/' . $paslon->foto) }}"
                                alt="Foto {{ $paslon->nama_kandidat }}"
                                class="paslon-photo w-full h-full object-cover object-top">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-red-300">
                                <svg class="w-20 h-20" fill="none" stroke="currentColor" stroke-width="1.3" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M4 16l4-4a3 3 0 014 0l4 4m-1-1l1-1a3 3 0 014 0l1 1M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span class="text-sm mt-2">Foto belum tersedia</span>
                            </div>
                        @endif

                        <!-- NOMOR URUT -->
                        <div class="absolute top-4 left-4 bg-red-700 text-white w-14 h-14 rounded-xl flex flex-col items-center justify-center shadow-lg border-2 border-white">
                            <span class="text-[10px] font-semibold">NOMOR</span>
                            <span class="text-xl font-extrabold">
                                {{ $paslon->no_urut }}
                            </span>
                        </div>


                        <!-- nama_kandidat PASLON -->
                        <div class="absolute bottom-0 left-0 right-0 bg-gradient-to-t from-black/90 to-transparent p-5 pt-20">
                            <h3 class="text-xl font-extrabold text-white">
                                {{ $paslon->nama_kandidat }}
                            </h3>

                            <p class="text-xs text-slate-200 mt-1">
                                Calon Kepala Desa
                            </p>
                        </div>


                        <!-- OVERLAY VISI MISI -->
                        <div class="paslon-overlay absolute inset-0 bg-gradient-to-br from-red-900/95 via-red-800/95 to-red-950/95 backdrop-blur-sm p-6 text-white overflow-y-auto">

                            <div class="mb-5">
                                <span class="text-amber-300 text-xs font-bold uppercase tracking-wider">
                                    Paslon Nomor {{ $paslon->no_urut }}
                                </span>

                                <h3 class="text-xl font-extrabold mt-1">
                                    {{ $paslon->nama_kandidat }}
                                </h3>
                            </div>

                            <!-- VISI -->
                            <div class="mb-5">
                                <h4 class="text-amber-300 font-extrabold text-sm uppercase mb-2">
                                    Visi
                                </h4>

                                <p class="text-sm leading-relaxed text-red-50 whitespace-pre-line">
                                    {{ $paslon->visi }}
                                </p>
                            </div>

                            <!-- MISI -->
                            <div>
                                <h4 class="text-amber-300 font-extrabold text-sm uppercase mb-2">
                                    Misi
                                </h4>

                                <p class="text-sm leading-relaxed text-red-50 whitespace-pre-line">
                                    {{ $paslon->misi }}
                                </p>
                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="col-span-full bg-white border border-red-100 rounded-2xl p-10 text-center">

                    <div class="text-red-300 mb-3">
                        <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M17 20h5V4H2v16h5m10 0v-4a4 4 0 00-4-4H9a4 4 0 00-4 4v4m12-13a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </div>

                    <h3 class="text-lg font-bold text-slate-800">
                        Belum Ada Calon
                    </h3>

                    <p class="text-sm text-slate-500 mt-2">
                        Silakan tambahkan data calon terlebih dahulu.
                    </p>

                    <a href="{{ route('admin.kandidat.index') }}"
                       class="inline-block mt-5 px-5 py-2.5 bg-red-700 text-white rounded-lg text-sm font-semibold hover:bg-red-800 transition">
                        Tambahkan calon
                    </a>

                </div>

            @endforelse

        </div>

    </main>


    <!-- FOOTER -->
    <footer class="border-t border-red-100 bg-white mt-12 py-5">
        <p class="text-center text-xs text-slate-500">
            © 2026 <span class="font-bold text-red-700">SuaraKita</span>.
            Sistem Pemilihan Kepala Desa.
        </p>
    </footer>

</body>
</html>
