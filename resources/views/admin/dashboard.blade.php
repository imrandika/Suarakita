<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SuaraKita - Dashboard Admin</title>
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
        .paslon-card {
            transition: transform 0.35s ease, box-shadow 0.35s ease;
        }
        .paslon-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 20px 35px rgba(127, 29, 29, 0.18) !important;
        }
        .paslon-photo-wrap {
            height: 400px;
            background-color: #fef2f2;
            position: relative;
            overflow: hidden;
        }
        .paslon-photo {
            transition: transform 0.5s ease;
        }
        .paslon-card:hover .paslon-photo {
            transform: scale(1.06);
        }
        .paslon-overlay {
            position: absolute;
            inset: 0;
            background: linear-gradient(135deg, rgba(127, 29, 29, 0.95), rgba(69, 10, 10, 0.95));
            color: #fff;
            padding: 1.5rem;
            overflow-y: auto;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.35s ease, visibility 0.35s ease;
        }
        .paslon-card:hover .paslon-overlay {
            opacity: 1;
            visibility: visible;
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
<body class="d-flex flex-column min-vh-100">

    <!-- NAVBAR -->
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
                    <a href="{{ route('admin.dashboard') }}" class="nav-link-sk active">Dashboard</a>
                    <a href="{{ route('admin.periode.index') }}" class="nav-link-sk">Periode</a>
                    <a href="{{ route('admin.pemilih.index') }}" class="nav-link-sk">Pemilih (NIK)</a>
                    <a href="{{ route('admin.kandidat.index') }}" class="nav-link-sk">Edit Calon</a>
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

    <!-- KONTEN DASHBOARD -->
    <main class="container flex-grow-1 py-5">
        <div class="text-center mb-5">
            <span class="badge rounded-pill text-uppercase px-3 py-2 mb-3" style="background-color: #fee2e2; color: #b91c1c;">
                Panel Administrator
            </span>
            <h1 class="display-6 fw-bolder text-dark">Dashboard Pemilihan Lurah</h1>
            <p class="text-secondary mb-0">
                Kelola jadwal periode pemilihan, data NIK pemilih, dan calon lurah yang terdaftar.
            </p>
        </div>

        @if (session('success'))
            <div class="alert alert-success rounded-3 mb-4">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger rounded-3 mb-4">{{ $errors->first() }}</div>
        @endif

        <!-- RINGKASAN STATUS & AKSI CEPAT -->
        <div class="row g-4 mb-5">
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4 d-flex align-items-center justify-content-between">
                        <div>
                            <div class="small text-secondary fw-medium">Jumlah Calon</div>
                            <div class="fs-2 fw-bolder mt-1" style="color: #b91c1c;">{{ $kandidat->count() }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">calon terdaftar</div>
                        </div>
                        <div class="rounded-4 d-flex align-items-center justify-content-center"
                             style="width: 56px; height: 56px; background-color: #fef2f2; color: #b91c1c;">
                            <svg width="30" height="30" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round"
                                      d="M16 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2m16 0v-2a4 4 0 00-3-3.87M14 3.13a4 4 0 010 7.75M14 11a4 4 0 100-8 4 4 0 000 8zM10 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4 d-flex flex-column justify-content-between gap-3">
                        <div>
                            <div class="small text-secondary fw-medium">Periode Pemilihan Aktif</div>
                            <div class="h5 fw-bolder text-dark mt-1 mb-0">
                                {{ $periode?->nama_periode ?? 'Belum Ada Periode Aktif' }}
                            </div>
                            @if ($periode)
                                <div class="text-secondary mt-1" style="font-size: 0.75rem;">
                                    {{ $periode->tanggal_mulai?->format('d M Y') }} – {{ $periode->tanggal_selesai?->format('d M Y') }}
                                </div>
                            @endif
                        </div>
                        <a href="{{ route('admin.periode.index') }}" class="btn btn-sk-primary btn-sm rounded-3 py-2">
                            + Tambah / Kelola Periode
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm rounded-4 h-100">
                    <div class="card-body p-4 d-flex flex-column justify-content-between gap-3">
                        <div>
                            <div class="small text-secondary fw-medium">Total Pemilih (DPT)</div>
                            <div class="fs-2 fw-bolder mt-1" style="color: #b91c1c;">{{ $totalDpt }}</div>
                            <div class="text-muted" style="font-size: 0.75rem;">
                                {{ $suaraMasuk }} sudah memilih &middot; {{ $belumMemilih }} belum memilih ({{ $persentasePartisipasi }}%)
                            </div>
                        </div>
                        <a href="{{ route('admin.pemilih.index') }}" class="btn btn-outline-danger btn-sm fw-semibold rounded-3 py-2">
                            + Tambah NIK Pemilih
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- DAFTAR PASLON -->
        <div class="mb-4">
            <h2 class="h4 fw-bolder text-dark mb-1">Daftar Calon</h2>
            <p class="text-secondary small mb-0">Arahkan kursor ke foto untuk melihat visi dan misi.</p>
        </div>

        <div class="row g-4 justify-content-center">
            @forelse ($kandidat as $paslon)
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="paslon-card card border-0 shadow rounded-4 overflow-hidden h-100">
                        <div class="paslon-photo-wrap">
                            @if ($paslon->foto)
                                <img src="{{ asset('storage/'.$paslon->foto) }}"
                                     alt="Foto {{ $paslon->nama_kandidat }}"
                                     class="paslon-photo w-100 h-100 object-fit-cover"
                                     style="object-position: top;">
                            @else
                                <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-danger text-opacity-50">
                                    <span class="small">Foto belum tersedia</span>
                                </div>
                            @endif

                            <!-- NOMOR URUT -->
                            <div class="position-absolute top-0 start-0 m-3 text-white rounded-3 d-flex flex-column align-items-center justify-content-center shadow border border-2 border-white"
                                 style="width: 56px; height: 56px; background-color: #b91c1c;">
                                <span style="font-size: 10px; font-weight: 600;">NOMOR</span>
                                <span class="fs-5 fw-bolder lh-1">{{ $paslon->no_urut }}</span>
                            </div>

                            <!-- NAMA PASLON -->
                            <div class="position-absolute bottom-0 start-0 end-0 p-4 text-white"
                                 style="background: linear-gradient(to top, rgba(0,0,0,0.88), transparent);">
                                <h3 class="h5 fw-bolder mb-0">{{ $paslon->nama_kandidat }}</h3>
                                <div class="small text-light opacity-75">Calon Kepala Desa</div>
                            </div>

                            <!-- OVERLAY VISI MISI -->
                            <div class="paslon-overlay">
                                <div class="mb-3">
                                    <span class="text-warning small fw-bold text-uppercase">Paslon Nomor {{ $paslon->no_urut }}</span>
                                    <h3 class="h5 fw-bolder mt-1 mb-0">{{ $paslon->nama_kandidat }}</h3>
                                </div>
                                <div class="mb-3">
                                    <h4 class="text-warning fw-bold small text-uppercase mb-1">Visi</h4>
                                    <p class="small mb-0" style="white-space: pre-line;">{{ $paslon->visi ?: '-' }}</p>
                                </div>
                                <div>
                                    <h4 class="text-warning fw-bold small text-uppercase mb-1">Misi</h4>
                                    <p class="small mb-0" style="white-space: pre-line;">{{ $paslon->misi ?: '-' }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4 p-5 text-center">
                        <h3 class="h5 fw-bold text-dark">Belum Ada Calon</h3>
                        <p class="text-secondary small mb-4">Silakan tambahkan data calon terlebih dahulu.</p>
                        <div>
                            <a href="{{ route('admin.kandidat.index') }}" class="btn btn-sk-primary px-4 py-2 rounded-3">
                                Tambahkan Calon
                            </a>
                        </div>
                    </div>
                </div>
            @endforelse
        </div>
    </main>

    <footer class="border-top bg-white mt-auto py-3">
        <p class="text-center text-secondary mb-0" style="font-size: 0.75rem;">
            &copy; 2026 <strong style="color: #b91c1c;">SuaraKita</strong>. Sistem Pemilihan Kepala Desa.
        </p>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
