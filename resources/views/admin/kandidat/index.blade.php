<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Paslon - SuaraKita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body style="font-family: 'Plus Jakarta Sans', sans-serif;
             background: linear-gradient(180deg, #fffafa 0%, #fef2f2 100%);
             min-height: 100vh;">

    <!-- Navbar -->
    <header class="bg-white shadow-md border-b border-red-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex flex-wrap items-center justify-between gap-4">

            <a href="{{ route('admin.dashboard') }}" class="text-2xl font-extrabold tracking-tight">
                <span class="text-red-700">Suara</span><span class="text-slate-900">Kita</span>
                <p class="text-xs font-medium text-slate-500 tracking-normal">
                    Panel Administrator
                </p>
            </a>

            <!-- MENU -->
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
                   class="px-4 py-2 rounded-lg text-slate-600 hover:bg-red-50 hover:text-red-700 text-sm font-semibold transition">
                    Pemilih (NIK)
                </a>

                <a href="{{ route('admin.kandidat.index') }}"
                   class="px-4 py-2 rounded-lg bg-red-700 text-white text-sm font-semibold">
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


    <!-- Konten -->
    <main class="max-w-7xl mx-auto px-6 py-10">

        <!-- Judul -->
        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">
                    Pengelolaan Calon
                </h2>
                <p class="text-gray-500 mt-2">
                    Kelola data calon lurah.
                </p>
            </div>

            <a href="{{ route('admin.kandidat.create') }}"
               class="bg-red-700 hover:bg-red-800 text-white px-5 py-3 rounded-lg font-semibold text-center">
                + Tambah Paslon
            </a>
        </div>

        <!-- Notifikasi -->
        @if (session('success'))
            <div class="bg-green-100 border border-green-300 text-green-700 px-5 py-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="bg-red-100 border border-red-300 text-red-700 px-5 py-3 rounded-lg mb-6">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Informasi Periode -->
        <div class="bg-white rounded-xl shadow-sm p-5 mb-8">
            <p class="text-sm text-gray-500">Periode pemilihan aktif</p>
            <h3 class="text-lg font-bold text-gray-800 mt-1">
                {{ $periode ? $periode->nama_periode : 'Belum ada periode aktif' }}
            </h3>
        </div>

        <!-- Daftar Paslon -->
        @if ($kandidats->count() > 0)

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">

                @foreach ($kandidats as $kandidat)

                    <div class="bg-white rounded-xl shadow-md overflow-hidden">

                        <!-- Foto dan Visi Misi -->
                        <div class="relative group h-80 bg-gray-200 overflow-hidden">

                            @if ($kandidat->foto)
                                <img
                                    src="{{ asset('storage/' . $kandidat->foto) }}"
                                    alt="Foto {{ $kandidat->nama_kandidat }}"
                                    class="w-full h-full object-cover object-top">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400">
                                    Foto belum tersedia
                                </div>
                            @endif

                            <!-- Overlay Visi Misi saat Hover -->
                            <div class="absolute inset-0 bg-black/85 text-white p-5 opacity-0 group-hover:opacity-100 transition duration-300 overflow-y-auto">

                                <h4 class="text-xl font-bold mb-2">
                                    Visi
                                </h4>

                                <p class="text-sm mb-5 whitespace-pre-line">
                                    {{ $kandidat->visi }}
                                </p>

                                <h4 class="text-xl font-bold mb-2">
                                    Misi
                                </h4>

                                <p class="text-sm whitespace-pre-line">
                                    {{ $kandidat->misi }}
                                </p>

                            </div>
                        </div>

                        <!-- Informasi Paslon -->
                        <div class="p-5">

                            <div class="flex justify-between items-center mb-3">
                                <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-bold">
                                    Nomor Urut {{ $kandidat->no_urut }}
                                </span>
                            </div>

                            <h3 class="text-lg font-bold text-gray-800">
                                {{ $kandidat->nama_kandidat }}
                            </h3>

                            <p class="text-gray-500 text-sm">
                                Calon Kepala Desa
                            </p>

                            <!-- Tombol Aksi -->
                            <div class="flex gap-3 mt-6">

                                <a href="{{ route('admin.kandidat.edit', $kandidat->id) }}"
                                   class="flex-1 text-center bg-yellow-500 hover:bg-yellow-600 text-white py-2 rounded-lg font-semibold">
                                    Edit
                                </a>

                                <form
                                    action="{{ route('admin.kandidat.destroy', $kandidat->id) }}"
                                    method="POST"
                                    class="flex-1"
                                    onsubmit="return confirm('Yakin ingin menghapus paslon ini?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="w-full bg-red-600 hover:bg-red-700 text-white py-2 rounded-lg font-semibold">
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </div>
                    </div>

                @endforeach

            </div>

        @else

            <!-- Jika Belum Ada Paslon -->
            <div class="bg-white rounded-xl shadow-sm p-12 text-center">

                <div class="text-5xl mb-4">🗳️</div>

                <h3 class="text-xl font-bold text-gray-800 mb-2">
                    Belum Ada Pasangan Calon
                </h3>

                <p class="text-gray-500 mb-6">
                    Silakan tambahkan pasangan calon untuk periode pemilihan aktif.
                </p>

                <a href="{{ route('admin.kandidat.create') }}"
                   class="inline-block bg-red-700 hover:bg-red-800 text-white px-6 py-3 rounded-lg font-semibold">
                    Tambah Paslon
                </a>

            </div>

        @endif

    </main>

</body>
</html>
