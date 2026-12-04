<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Periode Pemilihan - SuaraKita</title>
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
                    <a href="{{ route('admin.periode.index') }}" class="nav-link-sk active">Periode</a>
                    <a href="{{ route('admin.pemilih.index') }}" class="nav-link-sk">Pemilih (NIK)</a>
                    <a href="{{ route('admin.kandidat.index') }}" class="nav-link-sk">Edit Calon</a>
                    <a href="{{ route('admin.suara.index') }}" class="nav-link-sk">Rekap Suara</a>

                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm fw-semibold px-3">Keluar</button>
                    </form>
                </div>
            </nav>
        </div>
    </header>

    <main class="container py-5">
        <div class="mb-4">
            <span class="badge rounded-pill text-uppercase px-3 py-2 mb-2" style="background-color: #fee2e2; color: #b91c1c;">
                Manajemen Jadwal
            </span>
            <h1 class="h2 fw-bolder text-dark mb-1">Periode Pemilihan</h1>
            <p class="text-secondary small mb-0">
                Tambahkan atau aktifkan periode pemilihan agar pemilih dapat masuk menggunakan NIK.
            </p>
        </div>

        @if (session('success'))
            <div class="alert alert-success rounded-3 mb-4 small fw-medium">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger rounded-3 mb-4 small fw-medium">{{ $errors->first() }}</div>
        @endif

        <!-- FORM TAMBAH PERIODE -->
        <section class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <h2 class="h6 fw-bolder text-dark mb-3">Tambah Periode Pemilihan Baru</h2>

                <form action="{{ route('admin.periode.store') }}" method="POST" class="row g-3 align-items-end">
                    @csrf

                    <div class="col-12 col-md-6 col-lg-4">
                        <label for="nama_periode" class="form-label small fw-bold text-uppercase text-secondary">Nama Periode</label>
                        <input id="nama_periode"
                               type="text"
                               name="nama_periode"
                               value="{{ old('nama_periode') }}"
                               placeholder="Contoh: Pemilihan Lurah 2026"
                               required
                               maxlength="100"
                               class="form-control">
                    </div>

                    <div class="col-6 col-md-3 col-lg-2">
                        <label for="tanggal_mulai" class="form-label small fw-bold text-uppercase text-secondary">Tanggal Mulai</label>
                        <input id="tanggal_mulai"
                               type="date"
                               name="tanggal_mulai"
                               value="{{ old('tanggal_mulai', now()->toDateString()) }}"
                               required
                               class="form-control">
                    </div>

                    <div class="col-6 col-md-3 col-lg-2">
                        <label for="tanggal_selesai" class="form-label small fw-bold text-uppercase text-secondary">Tanggal Selesai</label>
                        <input id="tanggal_selesai"
                               type="date"
                               name="tanggal_selesai"
                               value="{{ old('tanggal_selesai', now()->addDays(7)->toDateString()) }}"
                               required
                               class="form-control">
                    </div>

                    <div class="col-6 col-md-6 col-lg-2">
                        <label for="status" class="form-label small fw-bold text-uppercase text-secondary">Status</label>
                        <select id="status" name="status" required class="form-select">
                            <option value="aktif" {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                            <option value="draft" {{ old('status') === 'draft' ? 'selected' : '' }}>Draft</option>
                            <option value="selesai" {{ old('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                    </div>

                    <div class="col-6 col-md-6 col-lg-2 d-grid">
                        <button type="submit" class="btn btn-sk-primary">+ Tambah</button>
                    </div>
                </form>
            </div>
        </section>

        <!-- DAFTAR PERIODE -->
        <section class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white py-3 px-4 d-flex justify-content-between align-items-center">
                <h2 class="h6 fw-bolder text-dark mb-0">Daftar Periode Pemilihan</h2>
                <span class="small fw-semibold text-secondary">Total: {{ $periodes->count() }} periode</span>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light text-uppercase text-secondary">
                        <tr>
                            <th class="px-4 py-3">Nama Periode</th>
                            <th class="px-4 py-3">Tanggal Mulai</th>
                            <th class="px-4 py-3">Tanggal Selesai</th>
                            <th class="px-4 py-3">Status</th>
                            <th class="px-4 py-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($periodes as $item)
                            <tr>
                                <td class="px-4 py-3 fw-bold text-dark">{{ $item->nama_periode }}</td>
                                <td class="px-4 py-3 text-secondary">{{ $item->tanggal_mulai?->format('d M Y') }}</td>
                                <td class="px-4 py-3 text-secondary">{{ $item->tanggal_selesai?->format('d M Y') }}</td>
                                <td class="px-4 py-3">
                                    @if ($item->status === 'aktif')
                                        <span class="badge rounded-pill text-bg-success">Aktif</span>
                                    @elseif ($item->status === 'draft')
                                        <span class="badge rounded-pill text-bg-warning">Draft</span>
                                    @else
                                        <span class="badge rounded-pill text-bg-secondary">Selesai</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <div class="d-inline-flex gap-2">
                                        <button type="button"
                                                class="btn btn-outline-primary btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editPeriodeModal{{ $item->id_periode }}">
                                            Edit
                                        </button>

                                        <form action="{{ route('admin.periode.toggle', $item) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                    class="btn btn-sm {{ $item->status === 'aktif' ? 'btn-outline-warning' : 'btn-outline-success' }}">
                                                {{ $item->status === 'aktif' ? 'Selesaikan' : 'Aktifkan' }}
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.periode.destroy', $item) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Hapus periode ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <!-- Modal Edit Periode -->
                            <div class="modal fade" id="editPeriodeModal{{ $item->id_periode }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content rounded-4 border-0 shadow">
                                        <form action="{{ route('admin.periode.update', $item) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">Edit Periode Pemilihan</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold">Nama Periode</label>
                                                    <input type="text" name="nama_periode" value="{{ $item->nama_periode }}" required maxlength="100" class="form-control">
                                                </div>
                                                <div class="row g-3 mb-3">
                                                    <div class="col-6">
                                                        <label class="form-label small fw-bold">Tanggal Mulai</label>
                                                        <input type="date" name="tanggal_mulai" value="{{ $item->tanggal_mulai?->toDateString() }}" required class="form-control">
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="form-label small fw-bold">Tanggal Selesai</label>
                                                        <input type="date" name="tanggal_selesai" value="{{ $item->tanggal_selesai?->toDateString() }}" required class="form-control">
                                                    </div>
                                                </div>
                                                <div>
                                                    <label class="form-label small fw-bold">Status</label>
                                                    <select name="status" required class="form-select">
                                                        <option value="aktif" {{ $item->status === 'aktif' ? 'selected' : '' }}>Aktif</option>
                                                        <option value="draft" {{ $item->status === 'draft' ? 'selected' : '' }}>Draft</option>
                                                        <option value="selesai" {{ $item->status === 'selesai' ? 'selected' : '' }}>Selesai</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-sk-primary">Simpan</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-5 text-center text-secondary">
                                    Belum ada periode pemilihan. Silakan tambahkan menggunakan form di atas.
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
