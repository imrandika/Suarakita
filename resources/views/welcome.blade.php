<!DOCTYPE html>
<html lang="id" style="scroll-behavior: smooth;">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SuaraKita — Portal Penyoblosan Merah Putih</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        :root {
            --sk-red: #8F0B13;
            --sk-red-dark: #75080F;
            --sk-ink: #171C26;
            --sk-muted: #525866;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: var(--sk-ink);
            background-color: #FFFDFD;
            overflow-x: hidden;
        }
        .sk-navbar {
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(8px);
            border-bottom: 1px solid #EFE2E2;
            transition: box-shadow 0.25s ease;
        }
        .nav-link-desktop {
            color: var(--sk-muted);
            font-weight: 500;
            font-size: 0.9rem;
            text-decoration: none;
            padding: 1.45rem 0.25rem;
            transition: color 0.2s ease;
        }
        .nav-link-desktop.is-active,
        .nav-link-desktop:hover {
            color: var(--sk-red);
            font-weight: 600;
        }
        #nav-indicator {
            position: absolute;
            bottom: 0;
            left: 0;
            height: 3px;
            background-color: var(--sk-red);
            border-radius: 999px 999px 0 0;
            pointer-events: none;
            opacity: 0;
            transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1), width 0.32s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease;
        }
        .btn-sk-primary {
            background-color: var(--sk-red);
            border-color: var(--sk-red);
            color: #fff;
            font-weight: 600;
        }
        .btn-sk-primary:hover:not(:disabled) {
            background-color: var(--sk-red-dark);
            border-color: var(--sk-red-dark);
            color: #fff;
        }
        .btn-sk-outline {
            border-color: #DDD0D0;
            color: var(--sk-ink);
            background-color: #fff;
            font-weight: 600;
        }
        .btn-sk-outline:hover {
            background-color: #FFF5F5;
            border-color: #C8A4A4;
            color: var(--sk-ink);
        }

        /* Scroll Reveal Animations */
        .reveal {
            opacity: 0;
            will-change: transform, opacity;
            transition: opacity 0.72s cubic-bezier(0.22, 1, 0.36, 1), transform 0.72s cubic-bezier(0.22, 1, 0.36, 1);
        }
        .reveal-up { transform: translateY(34px); }
        .reveal-scale { transform: scale(0.94) translateY(22px); }
        .reveal.is-visible { opacity: 1; transform: translate3d(0, 0, 0) scale(1); }

        /* 3D Candidate Carousel */
        .carousel-3d-stage {
            perspective: 1150px;
            transform-style: preserve-3d;
            height: 350px;
            position: relative;
        }
        .carousel-3d-card {
            position: absolute;
            top: 0;
            left: 50%;
            width: 240px;
            height: 320px;
            margin-left: -120px;
            transform-style: preserve-3d;
            border-radius: 1.35rem;
            overflow: hidden;
            background: #fff;
            border: 2px solid #F1D5D5;
            cursor: pointer;
            user-select: none;
            transition: transform 0.75s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.75s ease, box-shadow 0.75s ease;
        }
        @media (min-width: 576px) {
            .carousel-3d-stage { height: 375px; }
            .carousel-3d-card {
                width: 270px;
                height: 360px;
                margin-left: -135px;
            }
        }
        .carousel-dot {
            height: 8px;
            width: 8px;
            border: 0;
            border-radius: 999px;
            background-color: #E2CACA;
            padding: 0;
            transition: all 0.3s ease;
        }
        .carousel-dot.is-active {
            width: 24px;
            background-color: var(--sk-red);
        }

        /* Ballot Cards */
        .ballot-card {
            border: 1px solid #E6D9D9;
            border-radius: 1rem;
            background: #fff;
            transition: border-color 0.25s ease, background-color 0.25s ease, box-shadow 0.25s ease, opacity 0.25s ease, transform 0.25s ease;
        }
        .ballot-card:not(:disabled):hover { transform: translateY(-3px); }
        .ballot-card.is-selected {
            border-color: var(--sk-red);
            background-color: #FFF6F6;
            box-shadow: 0 12px 28px rgba(143, 11, 19, 0.12);
        }
        .radio-indicator {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            border: 2px solid #CBD2DC;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }
        .radio-indicator.is-chosen {
            width: 28px;
            height: 28px;
            border-color: var(--sk-red);
            background-color: var(--sk-red);
        }

        /* Modal & Spinner */
        .sk-modal-backdrop {
            position: fixed;
            inset: 0;
            z-index: 1055;
            background: rgba(15, 23, 42, 0.55);
            backdrop-filter: blur(4px);
            padding: 1rem;
        }
        @keyframes vote-spin { to { transform: rotate(360deg); } }
        @keyframes check-pop {
            0% { opacity: 0; transform: scale(0.4) rotate(-18deg); }
            65% { opacity: 1; transform: scale(1.12) rotate(4deg); }
            100% { opacity: 1; transform: scale(1) rotate(0deg); }
        }
        @keyframes check-stroke { from { stroke-dashoffset: 36; } to { stroke-dashoffset: 0; } }
        .vote-spinner-ring {
            width: 78px;
            height: 78px;
            border-radius: 50%;
            border: 4px solid #F4D9D9;
            border-top-color: var(--sk-red);
            animation: vote-spin 0.85s linear infinite;
        }
        .vote-check-pop { animation: check-pop 0.55s cubic-bezier(0.22, 1, 0.36, 1) forwards; }
        .vote-check-path {
            stroke-dasharray: 36;
            stroke-dashoffset: 36;
            animation: check-stroke 0.45s 0.18s ease-out forwards;
        }
    </style>
</head>
<body>

    @php
        $pemilihUser = auth('pemilih')->user();
        $adminUser = auth('web')->user();
        $displayUserName = $pemilihUser?->nama_lengkap ?? $adminUser?->name;

        $votedPaslon = null;
        if ($hasVoted && $votedCandidateId) {
            foreach ($paslonList as $item) {
                if ((int) $item['id'] === (int) $votedCandidateId) {
                    $votedPaslon = $item;
                    break;
                }
            }
        }

        $chartStats = [
            'total_votes' => $totalVotes,
            'items' => array_map(static fn (array $item): array => [
                'id' => $item['id'],
                'label' => 'Calon '.$item['nomor_label'].' — '.$item['nama_lengkap'],
                'votes_count' => $item['votes_count'],
                'percentage' => $item['percentage'],
                'color' => $item['color'],
            ], $paslonList),
        ];
    @endphp

    <!-- NAVBAR -->
    <header id="site-navbar" class="sk-navbar sticky-top">
        <div class="position-absolute top-0 start-0 end-0" style="height: 3px; pointer-events: none;">
            <div id="scroll-progress" style="height: 100%; width: 0; background-color: #8F0B13;"></div>
        </div>

        <div class="container d-flex align-items-center justify-content-between gap-3" style="height: 72px;">
            <a href="#dashboard" class="d-inline-flex align-items-center gap-2 text-decoration-none">
                <span class="rounded-3 d-inline-flex align-items-center justify-content-center text-white shadow-sm"
                      style="width: 36px; height: 36px; background-color: #8F0B13;">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </span>
                <span class="fs-5 fw-bolder text-dark">Suara<span style="color: #8F0B13;">Kita</span></span>
            </a>

            <nav aria-label="Navigasi Utama" class="d-none d-md-flex align-items-center position-relative h-100">
                <div id="desktop-nav-list" class="d-flex align-items-center gap-4 position-relative h-100">
                    <a href="#dashboard" data-nav-target="dashboard" class="nav-link-desktop is-active">Dashboard</a>
                    <a href="#tentang-calon" data-nav-target="tentang-calon" class="nav-link-desktop">Tentang Calon</a>
                    <a href="#pilih-calon" data-nav-target="pilih-calon" class="nav-link-desktop">Pilih Calon</a>
                    <span id="nav-indicator" aria-hidden="true"></span>
                </div>
            </nav>

            <div class="d-flex align-items-center gap-2">
                @if ($displayUserName)
                    <span class="d-none d-lg-inline-flex badge rounded-pill px-3 py-2 fw-semibold"
                          style="background-color: #FDF0F0; color: #8F0B13; border: 1px solid #F1CCCC;">
                        {{ $displayUserName }}
                    </span>
                @endif

                <form action="{{ route('logout') }}" method="POST" class="d-none d-sm-block">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger btn-sm fw-semibold px-3 py-2 rounded-3">
                        Keluar
                    </button>
                </form>

                <a href="#pilih-calon" class="btn btn-sk-primary btn-sm px-3 py-2 rounded-3">
                    Bilik Suara
                </a>

                <button type="button"
                        id="mobile-menu-toggle"
                        aria-label="Buka menu navigasi"
                        aria-expanded="false"
                        class="btn btn-outline-secondary btn-sm d-md-none">
                    ☰
                </button>
            </div>
        </div>

        <!-- Mobile Dropdown Nav -->
        <div id="mobile-nav-drawer" class="d-none d-md-none border-top bg-white px-3 py-3">
            <div class="d-grid gap-1">
                <a href="#dashboard" data-mobile-nav="dashboard" class="mobile-nav-link btn btn-sm text-start fw-semibold" style="color: #8F0B13; background-color: #FDF1F1;">Dashboard</a>
                <a href="#tentang-calon" data-mobile-nav="tentang-calon" class="mobile-nav-link btn btn-sm text-start text-secondary">Tentang Calon</a>
                <a href="#pilih-calon" data-mobile-nav="pilih-calon" class="mobile-nav-link btn btn-sm text-start text-secondary">Pilih Calon</a>
            </div>
            <div class="pt-2 mt-2 border-top">
                @if ($displayUserName)
                    <div class="px-2 py-1 small fw-semibold" style="color: #8F0B13;">Masuk sebagai: {{ $displayUserName }}</div>
                @endif
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm text-start w-100 fw-semibold text-secondary">Keluar</button>
                </form>
            </div>
        </div>
    </header>

    <main>
        <!-- SECTION 1: DASHBOARD -->
        <section id="dashboard" data-section="dashboard" class="py-5" style="background: linear-gradient(180deg, #FFFDFD 0%, #FFF9F9 55%, #FDF2F2 100%); scroll-margin-top: 72px;">
            <div class="container py-lg-4">
                <div class="row g-5 align-items-center">
                    <div class="col-12 col-lg-6">
                        <div class="reveal reveal-up" data-delay="0">
                            <span class="badge rounded-pill px-3 py-2 fw-semibold" style="background-color: #FDF0F0; color: #8F0B13; border: 1px solid #F1CCCC;">
                                {{ $periode?->nama_periode ?? 'Pemilihan Kepala Desa' }}
                            </span>
                        </div>

                        <h1 class="reveal reveal-up display-5 fw-bolder mt-4 lh-sm" data-delay="90">
                            Suara Anda<br>
                            Menentukan<br>
                            Arah Perubahan
                        </h1>

                        <p class="reveal reveal-up mt-3 text-secondary fs-6 lh-lg" data-delay="180">
                            Penyoblosan adalah wujud nyata kedaulatan rakyat. Kenali setiap calon lurah secara objektif, pahami visi dan misinya, lalu tentukan sikap Anda secara jujur, rahasia, dan bertanggung jawab.
                        </p>

                        <div class="reveal reveal-up mt-4 d-flex flex-wrap gap-3" data-delay="260">
                            <a href="#pilih-calon" class="btn btn-sk-primary px-4 py-3 rounded-3">
                                Mulai Penyoblosan
                            </a>
                            <a href="#tentang-calon" class="btn btn-sk-outline px-4 py-3 rounded-3">
                                Kenali Calon
                            </a>
                        </div>
                    </div>

                    <div class="col-12 col-lg-6 reveal reveal-scale" data-delay="160">
                        <div class="bg-white border rounded-4 p-4 shadow-sm overflow-hidden" style="border-color: #F0D9D9 !important;">
                            @if (count($paslonList) > 0)
                                <div id="candidate-3d-carousel">
                                    <div class="carousel-3d-stage w-100 mx-auto">
                                        @foreach ($paslonList as $index => $paslon)
                                            <div data-carousel-slide data-slide-index="{{ $index }}" class="carousel-3d-card shadow">
                                                <img src="{{ $paslon['foto_url'] }}"
                                                     alt="Foto Calon Lurah {{ $paslon['nama_lengkap'] }}"
                                                     class="w-100 h-100 object-fit-cover"
                                                     style="object-position: top;">

                                                <span class="position-absolute top-0 start-0 m-3 badge rounded-pill text-uppercase px-3 py-2"
                                                      style="background-color: rgba(143, 11, 19, 0.95);">
                                                    Calon {{ $paslon['nomor_label'] }}
                                                </span>

                                                <div class="position-absolute bottom-0 start-0 end-0 p-3 pt-5 text-white"
                                                     style="background: linear-gradient(to top, rgba(0,0,0,0.85), transparent);">
                                                    <div class="fw-bolder fs-6 text-truncate">{{ $paslon['nama_lengkap'] }}</div>
                                                    <div class="small text-light opacity-75">{{ $paslon['tagline'] }}</div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <div class="mt-3 d-flex align-items-center justify-content-center gap-2" id="carousel-dots">
                                        @foreach ($paslonList as $index => $paslon)
                                            <button type="button"
                                                    data-carousel-dot="{{ $index }}"
                                                    aria-label="Lihat Calon {{ $paslon['nomor_label'] }}"
                                                    class="carousel-dot {{ $index === 0 ? 'is-active' : '' }}">
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <div class="d-flex flex-column align-items-center justify-content-center text-center p-5 text-secondary" style="height: 320px;">
                                    <div class="fw-bold text-dark">Belum Ada Data Calon Lurah</div>
                                    <div class="small mt-1">Tambahkan data kandidat melalui panel admin untuk menampilkan foto calon.</div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- 3 Step Cards -->
                <div class="row g-4 mt-4">
                    <div class="col-12 col-md-4">
                        <article class="reveal reveal-up card h-100 border rounded-4 shadow-sm" data-delay="60">
                            <div class="card-body p-4">
                                <div class="small fw-bold text-uppercase" style="color: #8F0B13; letter-spacing: 0.08em;">Langkah 01</div>
                                <h2 class="h5 fw-bold mt-2">Pelajari Profil Calon</h2>
                                <p class="small text-secondary mb-0">Bandingkan gagasan, program kerja, serta komitmen visi dan misi setiap kandidat pada seksi Tentang Calon.</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-12 col-md-4">
                        <article class="reveal reveal-up card h-100 border rounded-4 shadow-sm" data-delay="180">
                            <div class="card-body p-4">
                                <div class="small fw-bold text-uppercase" style="color: #8F0B13; letter-spacing: 0.08em;">Langkah 02</div>
                                <h2 class="h5 fw-bold mt-2">Tentukan Sikap Anda</h2>
                                <p class="small text-secondary mb-0">Pilih calon lurah terbaik sesuai hati nurani Anda secara jujur, bebas, dan tanpa paksaan.</p>
                            </div>
                        </article>
                    </div>
                    <div class="col-12 col-md-4">
                        <article class="reveal reveal-up card h-100 border rounded-4 shadow-sm" data-delay="300">
                            <div class="card-body p-4">
                                <div class="small fw-bold text-uppercase" style="color: #8F0B13; letter-spacing: 0.08em;">Langkah 03</div>
                                <h2 class="h5 fw-bold mt-2">Kirim Surat Suara</h2>
                                <p class="small text-secondary mb-0">Pastikan pilihan sudah sesuai sebelum menekan tombol kirim agar suara Anda tercatat sah.</p>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION 2: TENTANG CALON -->
        <section id="tentang-calon" data-section="tentang-calon" class="py-5 border-top border-bottom" style="background-color: #FAEEEE; scroll-margin-top: 72px;">
            <div class="container py-lg-4">
                <div class="reveal reveal-up mb-5" style="max-width: 640px;" data-delay="0">
                    <div class="small fw-bold mb-2" style="color: #8F0B13;">Tentang Calon</div>
                    <h2 class="h1 fw-bolder text-dark">Profil Calon Lurah</h2>
                    <p class="text-secondary mb-0">Kenali visi dan misi masing-masing calon lurah sebelum Anda menuju bilik pemungutan suara.</p>
                </div>

                <div class="d-grid gap-4">
                    @forelse ($paslonList as $index => $paslon)
                        @php $photoOnLeft = $index % 2 === 1; @endphp
                        <article class="reveal reveal-up card border-0 shadow-sm rounded-4 p-4 p-sm-5" data-delay="{{ min($index * 100, 240) }}">
                            <div class="row g-4 align-items-center">
                                <div class="col-12 col-lg-8 {{ $photoOnLeft ? 'order-lg-2' : 'order-lg-1' }}">
                                    <div class="d-flex align-items-center gap-3">
                                        <span class="rounded-circle text-white fw-bold d-inline-flex align-items-center justify-content-center flex-shrink-0"
                                              style="width: 42px; height: 42px; background-color: #8F0B13;">
                                            {{ $paslon['nomor_label'] }}
                                        </span>
                                        <div>
                                            <h3 class="h4 fw-bolder mb-0">{{ $paslon['nama_lengkap'] }}</h3>
                                            <div class="small text-secondary">{{ $paslon['tagline'] }}</div>
                                        </div>
                                    </div>

                                    <div class="mt-4">
                                        <h4 class="h6 fw-bold mb-1">Visi</h4>
                                        <p class="small text-secondary mb-0">{{ $paslon['visi'] }}</p>
                                    </div>

                                    <div class="mt-3">
                                        <h4 class="h6 fw-bold mb-2">Misi</h4>
                                        <ul class="list-unstyled small text-secondary mb-0 d-grid gap-2">
                                            @foreach ($paslon['misi_list'] as $misiItem)
                                                <li class="d-flex align-items-start gap-2">
                                                    <span class="rounded-circle mt-2 flex-shrink-0" style="width: 6px; height: 6px; background-color: #8F0B13;"></span>
                                                    <span>{{ $misiItem }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>

                                <div class="col-12 col-lg-4 d-flex justify-content-center {{ $photoOnLeft ? 'order-lg-1' : 'order-lg-2' }}">
                                    <div class="rounded-circle p-1 bg-white border border-2 shadow-sm overflow-hidden" style="width: 210px; height: 210px; border-color: #E9CACA !important;">
                                        <img src="{{ $paslon['foto_url'] }}"
                                             alt="Foto {{ $paslon['nama_lengkap'] }}"
                                             class="w-100 h-100 rounded-circle object-fit-cover"
                                             style="object-position: top;">
                                    </div>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="card border rounded-4 p-5 text-center text-secondary small">
                            Belum ada data calon lurah di database kandidat.
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- SECTION 3: PILIH CALON & STATISTIK -->
        <section id="pilih-calon" data-section="pilih-calon" class="py-5" style="background: linear-gradient(180deg, #fff 0%, #FFFBFB 100%); scroll-margin-top: 72px;">
            <div class="container py-lg-4">
                <div class="reveal reveal-up mb-4" style="max-width: 640px;" data-delay="0">
                    <div class="small fw-bold mb-2" style="color: #8F0B13;">Bilik Suara Digital</div>
                    <h2 class="h1 fw-bolder text-dark">Pilih Calon Lurah Anda</h2>
                    <p class="text-secondary mb-0">
                        @if ($hasVoted)
                            Terima kasih telah berpartisipasi. Hak suara Anda telah tercatat pada calon pilihan Anda di bawah ini.
                        @else
                            Pilih salah satu calon lurah di bawah ini sesuai hati nurani Anda. Gunakan hak pilih Anda untuk kemajuan desa bersama.
                        @endif
                    </p>
                </div>

                @if (session('success'))
                    <div class="alert alert-success rounded-3 mb-4 small fw-medium">{{ session('success') }}</div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger rounded-3 mb-4 small fw-medium">{{ $errors->first() }}</div>
                @endif

                @php
                    $colClass = count($paslonList) >= 4 ? 'col-lg-3' : (count($paslonList) === 3 ? 'col-lg-4' : 'col-lg-6');
                @endphp
                <div id="ballot-cards-grid" class="row g-4 mt-2">
                    @forelse ($paslonList as $index => $paslon)
                        @php
                            $isChosen = $hasVoted && (int) $votedCandidateId === (int) $paslon['id'];
                            $isLockedOut = $hasVoted && ! $isChosen;
                        @endphp
                        <div class="col-12 col-sm-6 {{ $colClass }}">
                            <button type="button"
                                    data-ballot-card
                                    data-choice-key="{{ $paslon['choice_key'] }}"
                                    data-candidate-id="{{ $paslon['id'] }}"
                                    data-choice-label="Calon {{ $paslon['nomor_label'] }} — {{ $paslon['nama_lengkap'] }}"
                                    aria-pressed="{{ $isChosen ? 'true' : 'false' }}"
                                    @disabled($hasVoted)
                                    class="reveal reveal-up ballot-card {{ $isChosen ? 'is-selected' : '' }} {{ $isLockedOut ? 'opacity-50' : '' }} text-start w-100 h-100 p-4"
                                    data-delay="{{ min($index * 90, 270) }}">
                                <div class="d-flex align-items-center justify-content-between gap-2">
                                    <span class="badge rounded-pill text-uppercase px-3 py-2" style="background-color: #8F0B13;">
                                        Calon {{ $paslon['nomor_label'] }}
                                    </span>

                                    <span data-radio-indicator
                                          class="{{ $hasVoted && ! $isChosen ? 'd-none' : ($isChosen ? 'radio-indicator is-chosen' : 'radio-indicator') }}">
                                        <svg class="text-white {{ $isChosen ? '' : 'd-none' }}" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <polyline points="20 6 9 17 4 12"/>
                                        </svg>
                                    </span>
                                </div>

                                <div class="d-flex align-items-center gap-3 my-4">
                                    <img src="{{ $paslon['foto_url'] }}"
                                         alt="{{ $paslon['nama_lengkap'] }}"
                                         class="rounded-circle object-fit-cover border flex-shrink-0"
                                         style="width: 56px; height: 56px; object-position: top;">
                                    <div class="min-w-0">
                                        <h3 class="h6 fw-bold mb-0 text-truncate">{{ $paslon['nama_lengkap'] }}</h3>
                                        <div class="small text-secondary text-truncate">{{ $paslon['tagline'] }}</div>
                                    </div>
                                </div>

                                <div data-card-footer class="pt-3 border-top small fw-semibold {{ $isChosen ? 'text-danger' : 'text-secondary' }}">
                                    @if ($isChosen)
                                        Pilihan Anda (Tercatat)
                                    @elseif ($hasVoted)
                                        Calon Nomor Urut {{ $paslon['nomor_label'] }}
                                    @else
                                        Pilih Calon {{ $paslon['nomor_label'] }}
                                    @endif
                                </div>
                            </button>
                        </div>
                    @empty
                        <div class="col-12">
                            <div class="card border rounded-4 p-4 text-center text-secondary small">
                                Belum ada calon lurah yang tersedia untuk dipilih.
                            </div>
                        </div>
                    @endforelse
                </div>

                <!-- Status Pilihan & Submit Bar -->
                <div class="reveal reveal-up card border rounded-4 mt-4 shadow-sm" style="background-color: #FCFAFA;" data-delay="120">
                    <div class="card-body p-4 d-flex flex-column flex-sm-row align-items-sm-center justify-content-between gap-3">
                        <div>
                            <div class="text-uppercase fw-bold text-secondary" style="font-size: 0.7rem; letter-spacing: 0.08em;">Status Pilihan</div>
                            <div id="selected-status-text" class="fw-bold mt-1">
                                @if ($hasVoted && $votedPaslon)
                                    Pilihan tercatat: Calon {{ $votedPaslon['nomor_label'] }} — {{ $votedPaslon['nama_lengkap'] }}
                                @elseif ($hasVoted)
                                    Pilihan Anda sudah tercatat di sistem.
                                @else
                                    Pilihan aktif: Belum ada calon dipilih
                                @endif
                            </div>
                        </div>

                        @if (! $hasVoted)
                            <button type="button" id="open-confirm-modal-btn" disabled class="btn btn-sk-primary px-4 py-3 rounded-3">
                                Kirim Pilihan Saya
                            </button>
                        @else
                            <span id="voted-badge-pill" class="badge rounded-pill text-bg-success px-3 py-2 fs-6">
                                ✓ Suara Sudah Tercatat
                            </span>
                        @endif
                    </div>
                </div>

                <!-- STATISTIK PIE CHART -->
                <div id="statistik-suara" class="reveal reveal-up card border rounded-4 shadow-sm mt-5 p-4 p-sm-5" data-delay="140">
                    <div class="d-flex flex-column flex-sm-row align-items-sm-end justify-content-between gap-3 mb-4">
                        <div>
                            <div class="small fw-bold mb-1" style="color: #8F0B13;">Statistik Pemilihan</div>
                            <h3 class="h3 fw-bolder mb-1">Perolehan Suara Calon Lurah</h3>
                            <p class="small text-secondary mb-0">Distribusi suara masuk secara real-time berdasarkan pilihan pemilih.</p>
                        </div>
                        <div class="badge rounded-pill px-3 py-2 fs-6" style="background-color: #FDF0F0; color: #8F0B13; border: 1px solid #F1CCCC;">
                            Total Suara Masuk: <span id="total-votes-count">{{ $totalVotes }}</span>
                        </div>
                    </div>

                    <div class="row g-4 align-items-center">
                        <div class="col-12 col-lg-5 d-flex justify-content-center">
                            <div class="position-relative d-flex align-items-center justify-content-center" style="width: 260px; height: 260px;">
                                <canvas id="votes-pie-chart" class="{{ $totalVotes === 0 ? 'd-none' : '' }}"></canvas>
                                <div id="pie-empty-state"
                                     class="{{ $totalVotes > 0 ? 'd-none' : 'd-flex' }} rounded-circle border border-3 border-dashed flex-column align-items-center justify-content-center text-center p-4"
                                     style="width: 220px; height: 220px; background-color: #FFF9F9;">
                                    <span class="small fw-bold text-dark">Belum Ada Suara</span>
                                    <span class="text-secondary mt-1" style="font-size: 0.75rem;">Grafik pie akan muncul setelah suara pertama masuk.</span>
                                </div>
                            </div>
                        </div>

                        <div id="vote-stats-legend" class="col-12 col-lg-7 d-grid gap-3">
                            @foreach ($paslonList as $paslon)
                                <div data-stat-row="{{ $paslon['id'] }}" class="border rounded-4 p-3" style="background-color: #FFFCFC;">
                                    <div class="d-flex align-items-center justify-content-between gap-2 mb-2">
                                        <div class="d-flex align-items-center gap-2 min-w-0">
                                            <span class="rounded-circle flex-shrink-0" style="width: 14px; height: 14px; background-color: {{ $paslon['color'] }};"></span>
                                            <span class="small fw-bold text-truncate">Calon {{ $paslon['nomor_label'] }} — {{ $paslon['nama_lengkap'] }}</span>
                                        </div>
                                        <span data-stat-count class="small fw-bolder flex-shrink-0" style="color: #8F0B13;">
                                            {{ $paslon['votes_count'] }} suara ({{ $paslon['percentage'] }}%)
                                        </span>
                                    </div>
                                    <div class="progress rounded-pill" style="height: 10px; background-color: #F3E5E5;">
                                        <div data-stat-bar class="progress-bar rounded-pill"
                                             style="width: {{ $paslon['percentage'] }}%; background-color: {{ $paslon['color'] }};"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>

    <!-- FOOTER -->
    <footer class="text-white py-3" style="background-color: #880810;">
        <div class="container d-flex flex-column flex-sm-row align-items-center justify-content-between gap-2 small">
            <div class="fw-semibold">SuaraKita — Portal Penyoblosan Merah Putih</div>
            <p class="mb-0 opacity-75 text-center text-sm-end">Langsung, Umum, Bebas, Rahasia, Jujur, dan Adil.</p>
        </div>
    </footer>

    <!-- CONFIRMATION & ANIMATION MODAL -->
    <div id="vote-confirm-modal"
         class="sk-modal-backdrop d-none align-items-center justify-content-center"
         role="dialog"
         aria-modal="true"
         aria-labelledby="modal-title">
        <div class="card border-0 rounded-4 shadow-lg w-100 p-4" style="max-width: 440px;">
            <!-- State 1: Konfirmasi -->
            <div id="modal-confirm-state">
                <h3 id="modal-title" class="h5 fw-bolder text-dark">Konfirmasi Surat Suara</h3>
                <p class="small text-secondary mb-3">Pastikan pilihan calon lurah Anda sudah sesuai sebelum dikirim. Pilihan Anda:</p>

                <div id="modal-choice-box" class="alert py-2 px-3 small fw-bold mb-3" style="background-color: #FFF6F6; border: 1px solid #EED3D3; color: #8F0B13;">
                    Belum ada calon dipilih
                </div>

                <div id="modal-error-box" class="alert alert-danger d-none py-2 px-3 small fw-semibold mb-3"></div>

                @auth('pemilih')
                    <form id="real-vote-form" action="{{ route('voting.store') }}" method="POST" class="d-flex justify-content-end gap-2 mt-3">
                        @csrf
                        <input type="hidden" name="id_kandidat" id="form-id-kandidat" value="">
                        <button type="button" data-close-modal class="btn btn-outline-secondary px-3">Batal</button>
                        <button type="submit" id="confirm-submit-btn" class="btn btn-sk-primary px-4">Ya, Kirim Suara</button>
                    </form>
                @else
                    <div class="alert alert-warning small py-2 px-3 mb-3">
                        Anda sedang masuk sebagai Admin. Pengiriman suara resmi hanya dapat dilakukan menggunakan akun Pemilih (NIK).
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <button type="button" data-close-modal class="btn btn-outline-secondary px-3">Tutup</button>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-sk-primary px-4">Ke Panel Admin</a>
                    </div>
                @endauth
            </div>

            <!-- State 2: Loading -->
            <div id="modal-loading-state" class="d-none py-4 text-center">
                <div class="vote-spinner-ring mx-auto"></div>
                <h4 class="h5 fw-bolder mt-4">Mengirim Pilihan Anda...</h4>
                <p class="small text-secondary mb-0">Mohon tunggu sebentar, suara Anda sedang dicatat secara aman.</p>
            </div>

            <!-- State 3: Sukses -->
            <div id="modal-success-state" class="d-none py-4 text-center">
                <div class="rounded-circle bg-success bg-opacity-10 border border-2 border-success text-success d-flex align-items-center justify-content-center mx-auto vote-check-pop"
                     style="width: 78px; height: 78px;">
                    <svg width="38" height="38" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline class="vote-check-path" points="5 13 10 18 20 6"/>
                    </svg>
                </div>
                <h4 class="h5 fw-bolder mt-4">Pilihan Berhasil Dicatat!</h4>
                <p id="modal-success-candidate" class="small fw-semibold mb-4" style="color: #8F0B13;"></p>
                <button type="button" id="modal-done-btn" class="btn btn-sk-primary px-4">Selesai</button>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const navbar = document.getElementById('site-navbar');
            const scrollProgress = document.getElementById('scroll-progress');
            const navLinks = Array.from(document.querySelectorAll('[data-nav-target]'));
            const mobileNavLinks = Array.from(document.querySelectorAll('[data-mobile-nav]'));
            const navIndicator = document.getElementById('nav-indicator');
            const sections = Array.from(document.querySelectorAll('section[data-section]'));
            const mobileToggle = document.getElementById('mobile-menu-toggle');
            const mobileDrawer = document.getElementById('mobile-nav-drawer');

            let activeSectionId = 'dashboard';

            function moveNavIndicator(targetId) {
                const activeLink = navLinks.find((link) => link.dataset.navTarget === targetId);

                navLinks.forEach((link) => {
                    const isActive = link.dataset.navTarget === targetId;
                    link.classList.toggle('is-active', isActive);
                    if (isActive) {
                        link.setAttribute('aria-current', 'page');
                    } else {
                        link.removeAttribute('aria-current');
                    }
                });

                mobileNavLinks.forEach((link) => {
                    const isActive = link.dataset.mobileNav === targetId;
                    link.style.color = isActive ? '#8F0B13' : '';
                    link.style.backgroundColor = isActive ? '#FDF1F1' : '';
                    link.classList.toggle('fw-semibold', isActive);
                });

                if (activeLink && navIndicator) {
                    const width = activeLink.offsetWidth;
                    const left = activeLink.offsetLeft;
                    if (width > 0) {
                        navIndicator.style.width = `${width}px`;
                        navIndicator.style.transform = `translateX(${left}px)`;
                        navIndicator.style.opacity = '1';
                    }
                }
            }

            function updateScrollState() {
                const scrollY = window.scrollY || window.pageYOffset;
                const docHeight = document.documentElement.scrollHeight - window.innerHeight;

                if (scrollProgress && docHeight > 0) {
                    const progress = Math.min(100, Math.max(0, (scrollY / docHeight) * 100));
                    scrollProgress.style.width = `${progress}%`;
                }

                if (navbar) {
                    navbar.classList.toggle('shadow-sm', scrollY > 12);
                }

                const offset = (navbar ? navbar.offsetHeight : 72) + 90;
                let currentId = sections[0]?.dataset.section || 'dashboard';

                if (window.innerHeight + scrollY >= document.documentElement.scrollHeight - 24) {
                    currentId = sections[sections.length - 1]?.dataset.section || 'pilih-calon';
                } else {
                    for (const section of sections) {
                        if (scrollY + offset >= section.offsetTop) {
                            currentId = section.dataset.section;
                        }
                    }
                }

                if (currentId !== activeSectionId) {
                    activeSectionId = currentId;
                    moveNavIndicator(currentId);
                }
            }

            moveNavIndicator(activeSectionId);
            updateScrollState();

            let scrollTicking = false;
            window.addEventListener('scroll', () => {
                if (!scrollTicking) {
                    window.requestAnimationFrame(() => {
                        updateScrollState();
                        scrollTicking = false;
                    });
                    scrollTicking = true;
                }
            }, { passive: true });

            window.addEventListener('resize', () => moveNavIndicator(activeSectionId));

            document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
                anchor.addEventListener('click', (event) => {
                    const targetSelector = anchor.getAttribute('href');
                    if (!targetSelector || targetSelector === '#') {
                        return;
                    }
                    const targetEl = document.querySelector(targetSelector);
                    if (!targetEl) {
                        return;
                    }

                    event.preventDefault();
                    const headerHeight = navbar ? navbar.offsetHeight : 72;
                    const targetTop = targetEl.getBoundingClientRect().top + window.scrollY - headerHeight + 2;

                    window.scrollTo({ top: Math.max(0, targetTop), behavior: 'smooth' });

                    const sectionId = targetEl.dataset.section;
                    if (sectionId) {
                        activeSectionId = sectionId;
                        moveNavIndicator(sectionId);
                    }

                    if (mobileDrawer && !mobileDrawer.classList.contains('d-none')) {
                        mobileDrawer.classList.add('d-none');
                        mobileToggle?.setAttribute('aria-expanded', 'false');
                    }
                });
            });

            mobileToggle?.addEventListener('click', () => {
                const isHidden = mobileDrawer.classList.toggle('d-none');
                mobileToggle.setAttribute('aria-expanded', String(!isHidden));
            });

            // Scroll Reveal Observer
            const revealElements = Array.from(document.querySelectorAll('.reveal'));
            if (!('IntersectionObserver' in window)) {
                revealElements.forEach((el) => el.classList.add('is-visible'));
            } else {
                const revealObserver = new IntersectionObserver((entries, observer) => {
                    entries.forEach((entry) => {
                        if (!entry.isIntersecting) {
                            return;
                        }
                        const el = entry.target;
                        const delay = Number(el.dataset.delay || 0);
                        window.setTimeout(() => el.classList.add('is-visible'), delay);
                        observer.unobserve(el);
                    });
                }, { threshold: 0.12, rootMargin: '0px 0px -30px 0px' });

                revealElements.forEach((el) => revealObserver.observe(el));
            }

            // 3D Auto-Rotating Candidate Carousel
            const carouselContainer = document.getElementById('candidate-3d-carousel');
            const slides = Array.from(document.querySelectorAll('[data-carousel-slide]'));
            const dots = Array.from(document.querySelectorAll('[data-carousel-dot]'));

            if (slides.length > 0) {
                let currentSlide = 0;
                let carouselTimer = null;

                function render3DCarousel() {
                    const total = slides.length;
                    slides.forEach((slide, idx) => {
                        let offset = idx - currentSlide;
                        if (total > 2) {
                            if (offset > total / 2) offset -= total;
                            else if (offset < -total / 2) offset += total;
                        }

                        if (offset === 0) {
                            slide.style.transform = 'translate3d(0, 0, 0) scale(1) rotateY(0deg)';
                            slide.style.zIndex = '30';
                            slide.style.opacity = '1';
                            slide.style.filter = 'none';
                        } else if (offset === -1 || (total === 2 && offset === 1)) {
                            const dir = offset === -1 ? -1 : 1;
                            slide.style.transform = `translate3d(${dir * 45}%, 0, -140px) scale(0.82) rotateY(${-dir * 22}deg)`;
                            slide.style.zIndex = '20';
                            slide.style.opacity = '0.72';
                            slide.style.filter = 'brightness(0.92)';
                        } else if (offset === 1) {
                            slide.style.transform = 'translate3d(45%, 0, -140px) scale(0.82) rotateY(-22deg)';
                            slide.style.zIndex = '20';
                            slide.style.opacity = '0.72';
                            slide.style.filter = 'brightness(0.92)';
                        } else {
                            slide.style.transform = 'translate3d(0, 0, -260px) scale(0.68) rotateY(0deg)';
                            slide.style.zIndex = '10';
                            slide.style.opacity = '0';
                            slide.style.filter = 'brightness(0.85)';
                        }
                    });

                    dots.forEach((dot, idx) => dot.classList.toggle('is-active', idx === currentSlide));
                }

                function goToSlide(index) {
                    currentSlide = (index + slides.length) % slides.length;
                    render3DCarousel();
                }

                function startAutoRotate() {
                    if (slides.length <= 1) return;
                    stopAutoRotate();
                    carouselTimer = window.setInterval(() => goToSlide(currentSlide + 1), 2800);
                }

                function stopAutoRotate() {
                    if (carouselTimer !== null) {
                        window.clearInterval(carouselTimer);
                        carouselTimer = null;
                    }
                }

                render3DCarousel();
                startAutoRotate();

                slides.forEach((slide, idx) => {
                    slide.addEventListener('click', () => {
                        if (idx !== currentSlide) {
                            goToSlide(idx);
                            startAutoRotate();
                        } else {
                            document.querySelector('#tentang-calon')?.scrollIntoView({ behavior: 'smooth' });
                        }
                    });
                });

                dots.forEach((dot, idx) => {
                    dot.addEventListener('click', () => {
                        goToSlide(idx);
                        startAutoRotate();
                    });
                });

                carouselContainer?.addEventListener('mouseenter', stopAutoRotate);
                carouselContainer?.addEventListener('mouseleave', startAutoRotate);
            }

            // Pie Chart Perolehan Suara
            let pieChartInstance = null;
            const initialChartStats = @json($chartStats);
            const pieCanvas = document.getElementById('votes-pie-chart');
            const pieEmptyState = document.getElementById('pie-empty-state');
            const totalVotesCountEl = document.getElementById('total-votes-count');

            function renderOrUpdatePieChart(stats) {
                if (!stats) return;

                const totalVotes = Number(stats.total_votes || 0);
                if (totalVotesCountEl) {
                    totalVotesCountEl.textContent = String(totalVotes);
                }

                stats.items.forEach((item) => {
                    const row = document.querySelector(`[data-stat-row="${item.id}"]`);
                    if (!row) return;
                    const countEl = row.querySelector('[data-stat-count]');
                    const barEl = row.querySelector('[data-stat-bar]');
                    if (countEl) countEl.textContent = `${item.votes_count} suara (${item.percentage}%)`;
                    if (barEl) barEl.style.width = `${item.percentage}%`;
                });

                if (totalVotes === 0) {
                    pieCanvas?.classList.add('d-none');
                    pieEmptyState?.classList.remove('d-none');
                    pieEmptyState?.classList.add('d-flex');
                    return;
                }

                pieCanvas?.classList.remove('d-none');
                pieEmptyState?.classList.add('d-none');
                pieEmptyState?.classList.remove('d-flex');

                if (typeof Chart === 'undefined' || !pieCanvas) return;

                const labels = stats.items.map((item) => item.label);
                const dataValues = stats.items.map((item) => item.votes_count);
                const colors = stats.items.map((item) => item.color);

                if (pieChartInstance) {
                    pieChartInstance.data.labels = labels;
                    pieChartInstance.data.datasets[0].data = dataValues;
                    pieChartInstance.data.datasets[0].backgroundColor = colors;
                    pieChartInstance.update();
                } else {
                    pieChartInstance = new Chart(pieCanvas, {
                        type: 'pie',
                        data: {
                            labels,
                            datasets: [{
                                data: dataValues,
                                backgroundColor: colors,
                                borderColor: '#FFFFFF',
                                borderWidth: 3,
                                hoverOffset: 8,
                            }],
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: true,
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    callbacks: {
                                        label(context) {
                                            const value = Number(context.raw || 0);
                                            const pct = totalVotes > 0 ? ((value / totalVotes) * 100).toFixed(1) : '0.0';
                                            return ` ${context.label}: ${value} suara (${pct}%)`;
                                        },
                                    },
                                },
                            },
                        },
                    });
                }
            }

            renderOrUpdatePieChart(initialChartStats);

            // Interactive Ballot Selection & Animated Submission
            let hasVoted = @json($hasVoted);
            const ballotCards = Array.from(document.querySelectorAll('[data-ballot-card]'));
            const statusText = document.getElementById('selected-status-text');
            const modal = document.getElementById('vote-confirm-modal');
            const openModalBtn = document.getElementById('open-confirm-modal-btn');
            const modalChoiceBox = document.getElementById('modal-choice-box');
            const modalErrorBox = document.getElementById('modal-error-box');
            const modalConfirmState = document.getElementById('modal-confirm-state');
            const modalLoadingState = document.getElementById('modal-loading-state');
            const modalSuccessState = document.getElementById('modal-success-state');
            const modalSuccessCandidate = document.getElementById('modal-success-candidate');
            const modalDoneBtn = document.getElementById('modal-done-btn');
            const realVoteForm = document.getElementById('real-vote-form');
            const formCandidateInput = document.getElementById('form-id-kandidat');
            const confirmSubmitBtn = document.getElementById('confirm-submit-btn');

            let selectedChoice = { candidateId: '', label: '' };

            function selectBallotCard(card) {
                if (hasVoted) return;

                ballotCards.forEach((item) => {
                    const isSelected = item === card;
                    item.classList.toggle('is-selected', isSelected);
                    item.setAttribute('aria-pressed', String(isSelected));

                    const indicator = item.querySelector('[data-radio-indicator]');
                    const checkIcon = indicator?.querySelector('svg');
                    if (indicator && checkIcon) {
                        indicator.classList.toggle('is-chosen', isSelected);
                        checkIcon.classList.toggle('d-none', !isSelected);
                    }
                });

                selectedChoice = {
                    candidateId: card.dataset.candidateId || '',
                    label: card.dataset.choiceLabel || '',
                };

                if (statusText && selectedChoice.label) {
                    statusText.textContent = `Pilihan aktif: ${selectedChoice.label}`;
                }

                if (openModalBtn) {
                    openModalBtn.disabled = selectedChoice.candidateId === '';
                }
            }

            ballotCards.forEach((card) => card.addEventListener('click', () => selectBallotCard(card)));

            function lockCardsAfterVote(votedCandidateId, votedLabel) {
                hasVoted = true;

                ballotCards.forEach((item) => {
                    const isChosen = String(item.dataset.candidateId) === String(votedCandidateId);
                    item.disabled = true;
                    item.classList.toggle('is-selected', isChosen);
                    item.classList.toggle('opacity-50', !isChosen);
                    item.setAttribute('aria-pressed', String(isChosen));

                    const indicator = item.querySelector('[data-radio-indicator]');
                    const checkIcon = indicator?.querySelector('svg');
                    const footerEl = item.querySelector('[data-card-footer]');

                    if (indicator && checkIcon) {
                        if (isChosen) {
                            indicator.className = 'radio-indicator is-chosen';
                            checkIcon.classList.remove('d-none');
                        } else {
                            indicator.classList.add('d-none');
                        }
                    }

                    if (footerEl && isChosen) {
                        footerEl.classList.remove('text-secondary');
                        footerEl.classList.add('text-danger');
                        footerEl.textContent = 'Pilihan Anda (Tercatat)';
                    }
                });

                if (statusText && votedLabel) {
                    statusText.textContent = `Pilihan tercatat: ${votedLabel}`;
                }

                if (openModalBtn) {
                    openModalBtn.classList.add('d-none');
                }
            }

            function setModalStep(step) {
                modalConfirmState?.classList.toggle('d-none', step !== 'confirm');
                modalLoadingState?.classList.toggle('d-none', step !== 'loading');
                modalSuccessState?.classList.toggle('d-none', step !== 'success');
            }

            function openModal() {
                if (!modal || hasVoted || selectedChoice.candidateId === '') return;
                setModalStep('confirm');
                modalErrorBox?.classList.add('d-none');
                if (modalChoiceBox) modalChoiceBox.textContent = selectedChoice.label;
                if (formCandidateInput) formCandidateInput.value = selectedChoice.candidateId;
                if (confirmSubmitBtn) confirmSubmitBtn.disabled = selectedChoice.candidateId === '';
                modal.classList.remove('d-none');
                modal.classList.add('d-flex');
            }

            function closeModal() {
                if (!modal) return;
                modal.classList.add('d-none');
                modal.classList.remove('d-flex');
            }

            openModalBtn?.addEventListener('click', openModal);
            modal?.querySelectorAll('[data-close-modal]').forEach((btn) => btn.addEventListener('click', closeModal));
            modalDoneBtn?.addEventListener('click', closeModal);

            modal?.addEventListener('click', (event) => {
                if (event.target === modal && !modalLoadingState?.classList.contains('d-none')) return;
                if (event.target === modal) closeModal();
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && modal && !modal.classList.contains('d-none')) {
                    if (modalLoadingState?.classList.contains('d-none')) closeModal();
                }
            });

            realVoteForm?.addEventListener('submit', async (event) => {
                event.preventDefault();
                if (hasVoted || selectedChoice.candidateId === '') return;

                setModalStep('loading');
                modalErrorBox?.classList.add('d-none');

                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
                const submitStart = Date.now();

                try {
                    const response = await fetch(realVoteForm.action, {
                        method: 'POST',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                        },
                        body: JSON.stringify({ id_kandidat: Number(selectedChoice.candidateId) }),
                    });

                    const data = await response.json().catch(() => ({}));
                    const elapsed = Date.now() - submitStart;
                    if (elapsed < 850) {
                        await new Promise((resolve) => window.setTimeout(resolve, 850 - elapsed));
                    }

                    if (!response.ok || !data.success) {
                        setModalStep('confirm');
                        if (modalErrorBox) {
                            modalErrorBox.textContent = data.message || 'Gagal mencatat suara. Silakan coba lagi.';
                            modalErrorBox.classList.remove('d-none');
                        }
                        return;
                    }

                    if (modalSuccessCandidate) modalSuccessCandidate.textContent = selectedChoice.label;
                    setModalStep('success');
                    lockCardsAfterVote(data.voted_kandidat_id || selectedChoice.candidateId, selectedChoice.label);
                    if (data.stats) renderOrUpdatePieChart(data.stats);
                } catch (err) {
                    setModalStep('confirm');
                    if (modalErrorBox) {
                        modalErrorBox.textContent = 'Terjadi gangguan koneksi saat mengirim suara.';
                        modalErrorBox.classList.remove('d-none');
                    }
                }
            });
        });
    </script>
</body>
</html>
