<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bilik Suara | SuaraKita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(180deg, #FFFDFD 0%, #FAF0F0 100%);
            min-height: 100vh;
            color: #171C26;
        }
        .vote-option {
            border: 1px solid #E6D9D9;
            border-radius: 1rem;
            background: #fff;
            transition: transform 0.2s ease, border-color 0.2s ease, box-shadow 0.2s ease;
        }
        .vote-option:hover {
            transform: translateY(-3px);
        }
        .vote-option.is-selected {
            border-color: #8F0B13;
            background-color: #FFF6F6;
            box-shadow: 0 12px 28px rgba(143, 11, 19, 0.12);
        }
        .check-ring {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            border: 2px solid #CBD2DC;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .check-ring.is-active {
            border-color: #8F0B13;
            background-color: #8F0B13;
        }
        .btn-sk-primary {
            background-color: #8F0B13;
            border-color: #8F0B13;
            color: #fff;
            font-weight: 700;
        }
        .btn-sk-primary:hover:not(:disabled) {
            background-color: #75080F;
            border-color: #75080F;
            color: #fff;
        }
    </style>
</head>
<body class="d-flex flex-column min-vh-100">

    @php
        $pemilih = auth('pemilih')->user();
    @endphp

    <header class="navbar bg-white border-bottom sticky-top py-2">
        <div class="container">
            <a href="{{ route('home') }}" class="navbar-brand d-inline-flex align-items-center gap-2 fw-extrabold">
                <span class="rounded-3 d-inline-flex align-items-center justify-content-center text-white"
                      style="width: 36px; height: 36px; background-color: #8F0B13;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <polyline points="16 11 18 13 22 9"/>
                    </svg>
                </span>
                <span class="fw-bolder">Suara<span style="color: #8F0B13;">Kita</span></span>
            </a>

            <div class="d-flex align-items-center gap-3">
                @if ($pemilih)
                    <div class="d-none d-sm-block text-end">
                        <div class="small fw-bold">{{ $pemilih->nama_lengkap }}</div>
                        <div class="text-secondary" style="font-size: 0.72rem;">NIK: {{ $pemilih->nik }}</div>
                    </div>
                @endif

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm fw-semibold px-3">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="flex-grow-1 container py-5">
        <div class="mb-4" style="max-width: 680px;">
            <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background-color: #FDF0F0; color: #8F0B13; border: 1px solid #F1CCCC;">
                {{ $periode?->nama_periode ?? 'Bilik Suara Digital' }}
            </span>
            <h1 class="display-6 fw-bolder mt-3 mb-2">Pilih Surat Suara Anda</h1>
            <p class="text-secondary mb-0">
                Silakan pilih satu pasangan calon di bawah ini, lalu tekan tombol kirim. Hak suara hanya dapat digunakan satu kali.
            </p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger rounded-3 mb-4 small fw-medium">
                {{ $errors->first() }}
            </div>
        @endif

        <form id="official-voting-form" action="{{ route('voting.store') }}" method="POST">
            @csrf
            <input type="hidden" name="id_kandidat" id="selected-kandidat-id" value="">

            <div class="row g-4">
                @forelse ($kandidat as $index => $item)
                    @php
                        $nomorLabel = str_pad((string) ($item->no_urut ?: ($index + 1)), 2, '0', STR_PAD_LEFT);
                        $fotoUrl = $item->foto
                            ? asset('storage/'.ltrim((string) $item->foto, '/'))
                            : asset($index % 2 === 0 ? 'images/paslon-1.jpg' : 'images/paslon-2.jpg');
                    @endphp
                    <div class="col-12 col-md-6 col-lg-4">
                        <button type="button"
                                data-vote-card
                                data-kandidat-id="{{ $item->id }}"
                                data-kandidat-label="Paslon {{ $nomorLabel }} — {{ $item->nama_kandidat }}"
                                class="vote-option text-start w-100 h-100 p-4">
                            <div class="d-flex align-items-center justify-content-between mb-3">
                                <span class="badge rounded-pill px-3 py-2 text-uppercase" style="background-color: #8F0B13;">
                                    Paslon {{ $nomorLabel }}
                                </span>
                                <span data-check-ring class="check-ring">
                                    <svg class="d-none text-white" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                        <polyline points="20 6 9 17 4 12"/>
                                    </svg>
                                </span>
                            </div>

                            <div class="d-flex align-items-center gap-3 mb-3">
                                <img src="{{ $fotoUrl }}"
                                     alt="{{ $item->nama_kandidat }}"
                                     class="rounded-circle object-fit-cover border flex-shrink-0"
                                     style="width: 64px; height: 64px; object-position: top;">
                                <div>
                                    <h2 class="h6 fw-bolder mb-0">{{ $item->nama_kandidat }}</h2>
                                    <div class="text-secondary small">Nomor Urut {{ $nomorLabel }}</div>
                                </div>
                            </div>

                            @if ($item->visi)
                                <p class="small text-secondary border-top pt-3 mb-0">
                                    <strong class="text-dark">Visi:</strong> {{ \Illuminate\Support\Str::limit($item->visi, 120) }}
                                </p>
                            @endif
                        </button>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="card border rounded-4 p-4 text-center text-secondary small">
                            Belum ada pasangan calon terdaftar pada periode pemilihan aktif.
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="card border rounded-4 shadow-sm mt-4">
                <div class="card-body p-4 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
                    <div>
                        <div class="text-uppercase fw-bold text-secondary" style="font-size: 0.7rem; letter-spacing: 0.08em;">
                            Status Pilihan
                        </div>
                        <div id="official-status-text" class="fw-bold mt-1">
                            Belum ada pasangan calon dipilih
                        </div>
                    </div>

                    <button type="submit" id="official-submit-btn" disabled class="btn btn-sk-primary px-4 py-2.5 rounded-3">
                        Kirim Pilihan Saya
                    </button>
                </div>
            </div>
        </form>
    </main>

    <footer class="text-white text-center py-3 small" style="background-color: #880810;">
        SuaraKita — Langsung, Umum, Bebas, Rahasia, Jujur, dan Adil.
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const cards = Array.from(document.querySelectorAll('[data-vote-card]'));
            const hiddenInput = document.getElementById('selected-kandidat-id');
            const statusText = document.getElementById('official-status-text');
            const submitBtn = document.getElementById('official-submit-btn');

            cards.forEach((card) => {
                card.addEventListener('click', () => {
                    cards.forEach((item) => {
                        const active = item === card;
                        item.classList.toggle('is-selected', active);
                        const ring = item.querySelector('[data-check-ring]');
                        const icon = ring?.querySelector('svg');
                        if (ring && icon) {
                            ring.classList.toggle('is-active', active);
                            icon.classList.toggle('d-none', !active);
                        }
                    });

                    hiddenInput.value = card.dataset.kandidatId || '';
                    statusText.textContent = `Pilihan aktif: ${card.dataset.kandidatLabel}`;
                    submitBtn.disabled = !hiddenInput.value;
                });
            });
        });
    </script>
</body>
</html>
