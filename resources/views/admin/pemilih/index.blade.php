<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pemilih (NIK) - SuaraKita</title>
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
                    <a href="{{ route('admin.periode.index') }}" class="nav-link-sk">Periode</a>
                    <a href="{{ route('admin.pemilih.index') }}" class="nav-link-sk active">Pemilih (NIK)</a>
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
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-end gap-3 mb-4">
            <div>
                <span class="badge rounded-pill text-uppercase px-3 py-2 mb-2" style="background-color: #fee2e2; color: #b91c1c;">
                    Daftar Pemilih Tetap
                </span>
                <h1 class="h2 fw-bolder text-dark mb-1">Kelola Pemilih &amp; NIK</h1>
                <p class="text-secondary small mb-0">
                    Tambahkan NIK pemilih agar warga bisa login ke halaman pemilih menggunakan NIK mereka.
                </p>
            </div>

            @if ($periode)
                <div class="bg-white border rounded-3 px-3 py-2 small shadow-sm">
                    <span class="text-secondary">Periode Aktif:</span>
                    <strong class="ms-1" style="color: #b91c1c;">{{ $periode->nama_periode }}</strong>
                </div>
            @endif
        </div>

        @if (session('success'))
            <div class="alert alert-success rounded-3 mb-4 small fw-medium">{{ session('success') }}</div>
        @endif

        @if ($errors->any())
            <div class="alert alert-danger rounded-3 mb-4 small fw-medium">{{ $errors->first() }}</div>
        @endif

        <!-- FORM TAMBAH NIK PEMILIH -->
        <section class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-body p-4">
                <h2 class="h6 fw-bolder text-dark mb-3">Tambah NIK Pemilih Baru</h2>

                <form action="{{ route('admin.pemilih.store') }}" method="POST" class="row g-3 align-items-end">
                    @csrf

                    <div class="col-12 col-md-6 col-lg-3">
                        <label for="id_periode" class="form-label small fw-bold text-uppercase text-secondary">Periode Pemilihan</label>
                        <select id="id_periode" name="id_periode" required class="form-select">
                            <option value="">Pilih Periode</option>
                            @foreach ($periodes as $p)
                                <option value="{{ $p->id_periode }}"
                                    {{ old('id_periode', $periode?->id_periode) == $p->id_periode ? 'selected' : '' }}>
                                    {{ $p->nama_periode }} ({{ strtoupper($p->status) }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-12 col-md-6 col-lg-2">
                        <label for="nik" class="form-label small fw-bold text-uppercase text-secondary">NIK (16 Digit)</label>
                        <input id="nik"
                               type="text"
                               name="nik"
                               value="{{ old('nik') }}"
                               inputmode="numeric"
                               maxlength="16"
                               minlength="16"
                               placeholder="3201010101010001"
                               required
                               class="form-control">
                    </div>

                    <div class="col-12 col-md-6 col-lg-2">
                        <label for="nama_lengkap" class="form-label small fw-bold text-uppercase text-secondary">Nama Lengkap</label>
                        <input id="nama_lengkap"
                               type="text"
                               name="nama_lengkap"
                               value="{{ old('nama_lengkap') }}"
                               placeholder="Nama warga"
                               required
                               maxlength="100"
                               class="form-control">
                    </div>

                    <div class="col-8 col-md-4 col-lg-2">
                        <label for="alamat" class="form-label small fw-bold text-uppercase text-secondary">Alamat</label>
                        <input id="alamat"
                               type="text"
                               name="alamat"
                               value="{{ old('alamat') }}"
                               placeholder="Alamat"
                               maxlength="255"
                               class="form-control">
                    </div>

                    <div class="col-4 col-md-2 col-lg-1">
                        <label for="rt_rw" class="form-label small fw-bold text-uppercase text-secondary">RT/RW</label>
                        <input id="rt_rw"
                               type="text"
                               name="rt_rw"
                               value="{{ old('rt_rw') }}"
                               placeholder="01/01"
                               maxlength="10"
                               class="form-control">
                    </div>

                    <div class="col-12 col-lg-2 d-grid">
                        <button type="submit" class="btn btn-sk-primary">+ Tambah NIK</button>
                    </div>
                </form>
            </div>
        </section>

        <!-- FILTER & TABEL DPT -->
        <section class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-header bg-white py-3 px-4 d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
                <h2 class="h6 fw-bolder text-dark mb-0">Daftar Pemilih Terdaftar</h2>

                <form action="{{ route('admin.pemilih.index') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2">
                    <input type="text"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari NIK / nama..."
                           class="form-control form-control-sm"
                           style="width: 180px;">
                    <select name="id_periode" class="form-select form-select-sm" style="width: 170px;">
                        <option value="">Semua Periode</option>
                        @foreach ($periodes as $p)
                            <option value="{{ $p->id_periode }}" {{ (string) request('id_periode') === (string) $p->id_periode ? 'selected' : '' }}>
                                {{ $p->nama_periode }}
                            </option>
                        @endforeach
                    </select>
                    <select name="status" class="form-select form-select-sm" style="width: 150px;">
                        <option value="">Semua Status</option>
                        <option value="belum" {{ request('status') === 'belum' ? 'selected' : '' }}>Belum Memilih</option>
                        <option value="sudah" {{ request('status') === 'sudah' ? 'selected' : '' }}>Sudah Memilih</option>
                    </select>
                    <button type="submit" class="btn btn-dark btn-sm fw-semibold px-3">Filter</button>
                </form>
            </div>

            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0 small">
                    <thead class="table-light text-uppercase text-secondary">
                        <tr>
                            <th class="px-4 py-3">NIK</th>
                            <th class="px-4 py-3">Nama Lengkap</th>
                            <th class="px-4 py-3">Periode</th>
                            <th class="px-4 py-3">Alamat / RT-RW</th>
                            <th class="px-4 py-3">Status Pilih</th>
                            <th class="px-4 py-3 text-end">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($pemilihs as $item)
                            <tr>
                                <td class="px-4 py-3 font-monospace fw-bold text-dark">{{ $item->nik }}</td>
                                <td class="px-4 py-3 fw-semibold text-dark">{{ $item->nama_lengkap }}</td>
                                <td class="px-4 py-3 text-secondary">{{ $item->periode?->nama_periode ?? '-' }}</td>
                                <td class="px-4 py-3 text-secondary">
                                    {{ $item->alamat ?: '-' }}
                                    @if ($item->rt_rw)
                                        <span class="text-muted">({{ $item->rt_rw }})</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    @if ($item->status_pilih === 'sudah')
                                        <span class="badge rounded-pill text-bg-success">Sudah Memilih</span>
                                    @else
                                        <span class="badge rounded-pill text-bg-warning">Belum Memilih</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-end">
                                    <div class="d-inline-flex gap-2">
                                        <button type="button"
                                                class="btn btn-outline-primary btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#editPemilihModal{{ $item->id_pemilih }}">
                                            Edit
                                        </button>

                                        <form action="{{ route('admin.pemilih.destroy', $item) }}"
                                              method="POST"
                                              class="d-inline"
                                              onsubmit="return confirm('Hapus pemilih ini dari DPT?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <!-- Modal Edit Pemilih -->
                            <div class="modal fade" id="editPemilihModal{{ $item->id_pemilih }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content rounded-4 border-0 shadow">
                                        <form action="{{ route('admin.pemilih.update', $item) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <div class="modal-header">
                                                <h5 class="modal-title fw-bold">Edit Data Pemilih</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold">Periode Pemilihan</label>
                                                    <select name="id_periode" required class="form-select">
                                                        @foreach ($periodes as $p)
                                                            <option value="{{ $p->id_periode }}" {{ $item->id_periode == $p->id_periode ? 'selected' : '' }}>
                                                                {{ $p->nama_periode }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold">NIK (16 Digit)</label>
                                                    <input type="text" name="nik" value="{{ $item->nik }}" maxlength="16" minlength="16" required class="form-control">
                                                </div>
                                                <div class="mb-3">
                                                    <label class="form-label small fw-bold">Nama Lengkap</label>
                                                    <input type="text" name="nama_lengkap" value="{{ $item->nama_lengkap }}" maxlength="100" required class="form-control">
                                                </div>
                                                <div class="row g-3">
                                                    <div class="col-8">
                                                        <label class="form-label small fw-bold">Alamat</label>
                                                        <input type="text" name="alamat" value="{{ $item->alamat }}" maxlength="255" class="form-control">
                                                    </div>
                                                    <div class="col-4">
                                                        <label class="form-label small fw-bold">RT/RW</label>
                                                        <input type="text" name="rt_rw" value="{{ $item->rt_rw }}" maxlength="10" class="form-control">
                                                    </div>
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
                                <td colspan="6" class="px-4 py-5 text-center text-secondary">
                                    Belum ada data NIK pemilih terdaftar pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($pemilihs->hasPages())
                <div class="card-footer bg-white py-3 px-4">
                    {{ $pemilihs->links('pagination::bootstrap-5') }}
                </div>
            @endif
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.getElementById('nik')?.addEventListener('input', (event) => {
            event.target.value = event.target.value.replace(/\D/g, '').slice(0, 16);
        });
    </script>
</body>
</html>
