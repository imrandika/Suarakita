
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($kandidat) ? 'Edit Paslon' : 'Tambah Paslon' }} - SuaraKita</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-red-700 text-white px-8 py-4 flex justify-between items-center">
        <h1 class="text-xl font-bold">SuaraKita</h1>
        <a href="{{ route('admin.kandidat.index') }}"
           class="bg-white text-red-700 px-4 py-2 rounded-lg font-semibold">
            Kembali
        </a>
    </nav>

    <main class="max-w-3xl mx-auto p-6">
        <div class="bg-white rounded-xl shadow p-8">
            <h2 class="text-2xl font-bold text-gray-800 mb-6">
                {{ isset($kandidat) ? 'Edit Pasangan Calon' : 'Tambah Pasangan Calon' }}
            </h2>

            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-5">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form
                action="{{ isset($kandidat) ? route('admin.kandidat.update', $kandidat->id) : route('admin.kandidat.store') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                @if (isset($kandidat))
                    @method('PUT')
                @endif

                <div class="mb-5">
                    <label class="block font-semibold mb-2">Periode Pemilihan</label>

                    <select name="id_periode" required class="w-full border rounded-lg p-3">
                        <option value="">Pilih Periode Pemilihan</option>

                        @foreach ($periodes as $item)
                            <option value="{{ $item->id_periode }}"
                                {{ old('id_periode', $kandidat->id_periode ?? $periode->id_periode ?? '') == $item->id_periode ? 'selected' : '' }}>
                                Periode {{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d-m-Y') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-5">
                    <label class="block font-semibold mb-2">Nomor Urut</label>
                    <input type="number" name="no_urut" min="1" required
                        value="{{ old('no_urut', $kandidat->no_urut ?? '') }}"
                        class="w-full border rounded-lg p-3">
                </div>

                <div class="mb-5">
                    <label class="block font-semibold mb-2">Nama Kandidat</label>
                    <input type="text" name="nama_kandidat" required maxlength="100"
                        value="{{ old('nama_kandidat', $kandidat->nama_kandidat ?? '') }}"
                        class="w-full border rounded-lg p-3">
                </div>

                <div class="mb-5">
                    <label class="block font-semibold mb-2">Visi</label>
                    <textarea name="visi" rows="4" required
                        class="w-full border rounded-lg p-3">{{ old('visi', $kandidat->visi ?? '') }}</textarea>
                </div>

                <div class="mb-5">
                    <label class="block font-semibold mb-2">Misi</label>
                    <textarea name="misi" rows="5" required
                        class="w-full border rounded-lg p-3">{{ old('misi', $kandidat->misi ?? '') }}</textarea>
                </div>

                <div class="mb-6">
                    <label class="block font-semibold mb-2">Foto Paslon</label>

                    @if (isset($kandidat) && $kandidat->foto)
                        <img src="{{ asset('storage/' . $kandidat->foto) }}"
                             class="w-40 h-40 object-cover rounded-lg mb-3"
                             alt="Foto paslon">
                    @endif

                    <input type="file" name="foto" accept=".jpg,.jpeg,.png,.webp"
                        class="w-full border rounded-lg p-3">

                    <p class="text-sm text-gray-500 mt-1">
                        Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.
                    </p>
                </div>

                <button type="submit"
                    class="bg-red-700 hover:bg-red-800 text-white px-6 py-3 rounded-lg font-semibold">
                    {{ isset($kandidat) ? 'Simpan Perubahan' : 'Tambah Paslon' }}
                </button>
            </form>
        </div>
    </main>

</body>
</html>