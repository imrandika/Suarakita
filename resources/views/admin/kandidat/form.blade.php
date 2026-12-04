<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($kandidat) ? 'Edit Paslon' : 'Tambah Paslon' }} - SuaraKita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8f9fa;
        }
        .btn-sk-primary {
            background-color: #b91c1c;
            border-color: #b91c1c;
            color: #fff;
            font-weight: 600;
        }
        .btn-sk-primary:hover {
            background-color: #991b1b;
            border-color: #991b1b;
            color: #fff;
        }
    </style>
</head>
<body class="min-vh-100">

    <nav class="navbar text-white px-4 py-3" style="background-color: #b91c1c;">
        <div class="container d-flex justify-content-between align-items-center">
            <h1 class="h5 fw-bold mb-0 text-white">SuaraKita</h1>
            <a href="{{ route('admin.kandidat.index') }}" class="btn btn-light btn-sm fw-semibold text-danger px-3">
                Kembali
            </a>
        </div>
    </nav>

    <main class="container py-5" style="max-width: 760px;">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-4 p-md-5">
                <h2 class="h4 fw-bold text-dark mb-4">
                    {{ isset($kandidat) ? 'Edit Pasangan Calon' : 'Tambah Pasangan Calon' }}
                </h2>

                @if ($errors->any())
                    <div class="alert alert-danger rounded-3 mb-4 small">
                        @foreach ($errors->all() as $error)
                            <div>{{ $error }}</div>
                        @endforeach
                    </div>
                @endif

                <form action="{{ isset($kandidat) ? route('admin.kandidat.update', $kandidat->id) : route('admin.kandidat.store') }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf

                    @if (isset($kandidat))
                        @method('PUT')
                    @endif

                    <div class="mb-3">
                        <label for="id_periode" class="form-label fw-semibold">Periode Pemilihan</label>
                        <select id="id_periode" name="id_periode" required class="form-select form-select-lg fs-6">
                            <option value="">Pilih Periode Pemilihan</option>
                            @foreach ($periodes as $item)
                                <option value="{{ $item->id_periode }}"
                                    {{ old('id_periode', $kandidat->id_periode ?? '') == $item->id_periode ? 'selected' : '' }}>
                                    {{ $item->nama_periode }} ({{ \Carbon\Carbon::parse($item->tanggal_mulai)->format('d-m-Y') }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="no_urut" class="form-label fw-semibold">Nomor Urut</label>
                        <input id="no_urut"
                               type="number"
                               name="no_urut"
                               min="1"
                               required
                               value="{{ old('no_urut', $kandidat->no_urut ?? '') }}"
                               class="form-control form-control-lg fs-6">
                    </div>

                    <div class="mb-3">
                        <label for="nama_kandidat" class="form-label fw-semibold">Nama Kandidat</label>
                        <input id="nama_kandidat"
                               type="text"
                               name="nama_kandidat"
                               required
                               maxlength="100"
                               value="{{ old('nama_kandidat', $kandidat->nama_kandidat ?? '') }}"
                               class="form-control form-control-lg fs-6">
                    </div>

                    <div class="mb-3">
                        <label for="visi" class="form-label fw-semibold">Visi</label>
                        <textarea id="visi" name="visi" rows="4" required class="form-control">{{ old('visi', $kandidat->visi ?? '') }}</textarea>
                    </div>

                    <div class="mb-3">
                        <label for="misi" class="form-label fw-semibold">Misi</label>
                        <textarea id="misi" name="misi" rows="5" required class="form-control">{{ old('misi', $kandidat->misi ?? '') }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label for="foto" class="form-label fw-semibold">Foto Paslon</label>

                        @if (isset($kandidat) && $kandidat->foto)
                            <div class="mb-2">
                                <img src="{{ asset('storage/'.$kandidat->foto) }}"
                                     class="rounded-3 object-fit-cover border"
                                     style="width: 150px; height: 150px;"
                                     alt="Foto paslon">
                            </div>
                        @endif

                        <input id="foto" type="file" name="foto" accept=".jpg,.jpeg,.png,.webp" class="form-control">
                        <div class="form-text">Format JPG, JPEG, PNG, atau WEBP. Maksimal 2 MB.</div>
                    </div>

                    <button type="submit" class="btn btn-sk-primary px-4 py-2 rounded-3">
                        {{ isset($kandidat) ? 'Simpan Perubahan' : 'Tambah Paslon' }}
                    </button>
                </form>
            </div>
        </div>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
