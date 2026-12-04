<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Paslon - SuaraKita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(180deg, #fffafa 0%, #fef2f2 100%);
            min-height: 100vh;
        }
        .nav-link-sk {
            color: #475569;
            font-weight: 600;
            font-size: 0.875rem;
            border-radius: 0.5rem;
            padding: 0.5rem 0.9rem;
            text-decoration: none;
        }
        .nav-link-sk:hover {
            background-color: #fef2f2;
            color: #b91c1c;
        }
        .nav-link-sk.active {
            background-color: #b91c1c;
            color: #fff;
        }
        .paslon-photo-box {
            height: 320px;
            background-color: #fef2f2;
            overflow: hidden;
            position: relative;
        }
        .paslon-overlay {
            position: absolute;
            inset: 0;
            background: rgba(127, 29, 29, 0.94);
            color: #fff;
            padding: 1.25rem;
            overflow-y: auto;
            opacity: 0;
            transition: opacity 0.3s ease;
        }
        .paslon-photo-box:hover .paslon-overlay {
            opacity: 1;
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
<body>

    <header class="navbar navbar-expand-lg bg-white border-bottom shadow-sm sticky-top py-3">
        <div class="container">
            <a href="{{ route('admin.dashboard') }}" class="navbar-brand lh-1 fw-bolder">
                <span class="fs-4"><span style="color: #b91c1c;">Suara</span><span class="text-dark">Kita</span></span>
                <div class="text-secondary fw-medium mt-1" style="font-size: 0.75rem;">Panel Administrator</div>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#adminNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <nav class="collapse navbar-collapse justify-content-end" id="adminNavbar">
                <div class="d-flex flex-wrap align-items-center gap-2 mt-3 mt-lg-0">
                    <a href="{{ route('admin.dashboard') }}" class="nav-link-sk">Dashboard</a>
                    <a href="{{ route('admin.periode.index') }}" class="nav-link-sk">Periode</a>
                    <a href="{{ route('admin.pemilih.index') }}" class="nav-link-sk">Pemilih (NIK)</a>
                    <a href="{{ route('admin.kandidat.index') }}" class="nav-link-sk active">Edit Calon</a>
                    <a href="{{ route('admin.suara.index') }}" class="nav-link-sk">Rekap Suara</a>

                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm fw-semibold px-3">
                            Keluar
                        </button>
                    </form>
                </div>
            </nav>
        </div>
    </header>

    <main class="container py-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <h2 class="fw-bold text-dark mb-1">Pengelolaan Calon</h2>
                <p class="text-secondary mb-0">Kelola data calon lurah.</p>
            </div>
            <a href="{{ route('admin.kandidat.create') }}" class="btn btn-sk-primary px-4 py-2 rounded-3">
                + Tambah Paslon
            </a>
        </div>

        @if (session('success'))
            <div class="alert alert-success rounded-3 mb-4">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger rounded-3 mb-4">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <div class="small text-secondary">Periode pemilihan aktif</div>
                <div class="h5 fw-bold text-dark mb-0 mt-1">
                    {{ $periode ? $periode->nama_periode.' (#'.$periode->id_periode.')' : 'Belum ada periode aktif' }}
                </div>
            </div>
        </div>

        @if ($kandidats->count() > 0)
            <div class="row g-4">
                @foreach ($kandidats as $kandidat)
                    <div class="col-12 col-sm-6 col-lg-4">
                        <div class="card border-0 shadow rounded-4 overflow-hidden h-100">
                            <div class="paslon-photo-box">
                                @if ($kandidat->foto)
                                    <img src="{{ asset('storage/'.$kandidat->foto) }}"
                                         alt="Foto {{ $kandidat->nama_kandidat }}"
                                         class="w-100 h-100 object-fit-cover"
                                         style="object-position: top;">
                                @else
                                    <div class="w-100 h-100 d-flex align-items-center justify-content-center text-secondary small">
                                        Foto belum tersedia
                                    </div>
                                @endif

                                <div class="paslon-overlay">
                                    <h4 class="h6 fw-bold text-warning text-uppercase mb-2">Visi</h4>
                                    <p class="small mb-3" style="white-space: pre-line;">{{ $kandidat->visi ?: '-' }}</p>
                                    <h4 class="h6 fw-bold text-warning text-uppercase mb-2">Misi</h4>
                                    <p class="small mb-0" style="white-space: pre-line;">{{ $kandidat->misi ?: '-' }}</p>
                                </div>
                            </div>

                            <div class="card-body p-4 d-flex flex-column">
                                <div class="mb-2">
                                    <span class="badge rounded-pill text-bg-danger bg-opacity-10 text-danger px-3 py-2 fw-bold">
                                        Nomor Urut {{ $kandidat->no_urut }}
                                    </span>
                                </div>

                                <h3 class="h5 fw-bold text-dark mb-1">{{ $kandidat->nama_kandidat }}</h3>
                                <p class="text-secondary small mb-3">Calon Kepala Desa</p>

                                <div class="d-flex gap-2 mt-auto">
                                    <a href="{{ route('admin.kandidat.edit', $kandidat->id) }}"
                                       class="btn btn-warning text-white fw-semibold flex-fill">
                                        Edit
                                    </a>

                                    <form action="{{ route('admin.kandidat.destroy', $kandidat->id) }}"
                                          method="POST"
                                          class="flex-fill"
                                          onsubmit="return confirm('Yakin ingin menghapus paslon ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger fw-semibold w-100">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
                <h3 class="h5 fw-bold text-dark mb-2">Belum Ada Pasangan Calon</h3>
                <p class="text-secondary mb-4">Silakan tambahkan pasangan calon untuk periode pemilihan aktif.</p>
                <div>
                    <a href="{{ route('admin.kandidat.create') }}" class="btn btn-sk-primary px-4 py-2 rounded-3">
                        Tambah Paslon
                    </a>
                </div>
            </div>
        @endif
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
