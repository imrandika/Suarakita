<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rekapitulasi Suara - SuaraKita</title>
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
                    <a href="{{ route('admin.kandidat.index') }}" class="nav-link-sk">Edit Calon</a>
                    <a href="{{ route('admin.suara.index') }}" class="nav-link-sk active">Rekap Suara</a>

                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm fw-semibold px-3">Keluar</button>
                    </form>
                </div>
            </nav>
        </div>
    </header>

    <main class="container py-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
            <div>
                <span class="badge rounded-pill text-uppercase px-3 py-2 mb-2" style="background-color: #fee2e2; color: #b91c1c;">
                    Hasil Pemilihan
                </span>
                <h1 class="h2 fw-bolder text-dark mb-1">Rekapitulasi Perolehan Suara</h1>
                <p class="text-secondary small mb-0">
                    Periode: <strong>{{ $periode?->nama_periode ?? 'Belum Ada Periode' }}</strong>
                </p>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('admin.suara.export-pdf') }}" class="btn btn-danger fw-semibold px-3">
                    Unduh Berita Acara (PDF)
                </a>
                <a href="{{ route('admin.suara.export-excel') }}" class="btn btn-success fw-semibold px-3">
                    Unduh Rekap (Excel)
                </a>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-warning rounded-3 mb-4 small fw-medium">{{ $errors->first() }}</div>
        @endif

        <div class="row g-4 mb-4">
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <div class="small text-secondary">Total DPT</div>
                        <div class="fs-2 fw-bolder text-dark">{{ $totalDpt }}</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <div class="small text-secondary">Suara Masuk</div>
                        <div class="fs-2 fw-bolder text-success">{{ $suaraMasuk }}</div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-md-4">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <div class="small text-secondary">Belum Memilih</div>
                        <div class="fs-2 fw-bolder text-warning">{{ $belumMemilih }}</div>
                    </div>
                </div>
            </div>
        </div>

        <section class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white py-3 px-4">
                <h2 class="h6 fw-bolder text-dark mb-0">Perolehan Suara Per Kandidat</h2>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light text-uppercase text-secondary">
                        <tr>
                            <th class="px-4 py-3">No. Urut</th>
                            <th class="px-4 py-3">Nama Kandidat</th>
                            <th class="px-4 py-3">Jumlah Suara</th>
                            <th class="px-4 py-3" style="min-width: 220px;">Persentase</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $pembagi = max($suaraMasuk, 1);
                        @endphp
                        @forelse ($hasilKandidat as $kandidat)
                            @php
                                $persen = round(($kandidat->pencatatan_suara_count / $pembagi) * 100, 2);
                            @endphp
                            <tr>
                                <td class="px-4 py-3 fw-bold">{{ $kandidat->no_urut }}</td>
                                <td class="px-4 py-3 fw-semibold text-dark">{{ $kandidat->nama_kandidat }}</td>
                                <td class="px-4 py-3 fw-bold" style="color: #b91c1c;">{{ $kandidat->pencatatan_suara_count }} suara</td>
                                <td class="px-4 py-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="progress flex-grow-1" style="height: 10px;">
                                            <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $persen }}%;"></div>
                                        </div>
                                        <span class="fw-bold">{{ $persen }}%</span>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-5 text-center text-secondary">
                                    Belum ada data kandidat untuk periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
