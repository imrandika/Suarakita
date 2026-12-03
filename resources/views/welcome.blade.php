<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SuaraKita — Portal Penyoblosan Merah Putih</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #171C26;
            background-color: #FFFDFD;
            overflow-x: hidden;
        }

        /* Scroll Reveal Animations */
        .reveal {
            opacity: 0;
            will-change: transform, opacity;
            transition:
                opacity 0.72s cubic-bezier(0.22, 1, 0.36, 1),
                transform 0.72s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .reveal-up {
            transform: translateY(34px);
        }

        .reveal-scale {
            transform: scale(0.94) translateY(22px);
        }

        .reveal.is-visible {
            opacity: 1;
            transform: translate3d(0, 0, 0) scale(1);
        }

        /* 3D Candidate Carousel */
        .carousel-3d-stage {
            perspective: 1150px;
            transform-style: preserve-3d;
        }

        .carousel-3d-card {
            position: absolute;
            top: 0;
            left: 50%;
            width: 240px;
            height: 320px;
            margin-left: -120px;
            transform-style: preserve-3d;
            transition:
                transform 0.75s cubic-bezier(0.22, 1, 0.36, 1),
                opacity 0.75s ease,
                box-shadow 0.75s ease;
            will-change: transform, opacity;
        }

        @media (min-width: 640px) {
            .carousel-3d-card {
                width: 270px;
                height: 360px;
                margin-left: -135px;
            }
        }

        /* Active ballot card styling */
        .ballot-card {
            transition:
                border-color 0.25s ease,
                background-color 0.25s ease,
                box-shadow 0.25s ease,
                opacity 0.25s ease,
                transform 0.25s cubic-bezier(0.22, 1, 0.36, 1);
        }

        .ballot-card:not(:disabled):hover {
            transform: translateY(-3px);
        }

        .ballot-card.is-selected {
            border-color: #8F0B13;
            background-color: #FFF6F6;
            box-shadow: 0 12px 28px rgba(143, 11, 19, 0.12);
        }

        /* Sliding navbar underline */
        #nav-indicator {
            transition:
                transform 0.32s cubic-bezier(0.22, 1, 0.36, 1),
                width 0.32s cubic-bezier(0.22, 1, 0.36, 1),
                opacity 0.2s ease;
        }

        /* Spinning & Checkmark Pop Animations */
        @keyframes vote-spin {
            to {
                transform: rotate(360deg);
            }
        }

        @keyframes check-pop {
            0% {
                opacity: 0;
                transform: scale(0.4) rotate(-18deg);
            }
            65% {
                opacity: 1;
                transform: scale(1.12) rotate(4deg);
            }
            100% {
                opacity: 1;
                transform: scale(1) rotate(0deg);
            }
        }

        @keyframes check-stroke {
            from {
                stroke-dashoffset: 36;
            }
            to {
                stroke-dashoffset: 0;
            }
        }

        .vote-spinner-ring {
            animation: vote-spin 0.85s linear infinite;
        }

        .vote-check-pop {
            animation: check-pop 0.55s cubic-bezier(0.22, 1, 0.36, 1) forwards;
        }

        .vote-check-path {
            stroke-dasharray: 36;
            stroke-dashoffset: 36;
            animation: check-stroke 0.45s 0.18s ease-out forwards;
        }
    </style>
</head>
<body class="antialiased selection:bg-[#8F0B13] selection:text-white">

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
    <header id="site-navbar" class="sticky top-0 z-50 bg-white/95 backdrop-blur-md border-b border-[#EFE2E2] transition-shadow duration-300">
        <!-- Scroll Progress Bar -->
        <div class="absolute top-0 left-0 right-0 h-[2.5px] bg-transparent pointer-events-none">
            <div id="scroll-progress" class="h-full bg-[#8F0B13] w-0 transition-[width] duration-75 ease-out"></div>
        </div>

        <div class="max-w-6xl mx-auto px-5 sm:px-6 h-[72px] flex items-center justify-between gap-4">
            <!-- Brand -->
            <a href="#dashboard" class="inline-flex items-center gap-2.5 group shrink-0">
                <span class="w-9 h-9 rounded-lg bg-[#8F0B13] text-white flex items-center justify-center shadow-sm group-hover:bg-[#75080F] transition-colors">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                        <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                    </svg>
                </span>
                <span class="text-lg font-extrabold tracking-tight text-[#171C26]">
                    Suara<span class="text-[#8F0B13]">Kita</span>
                </span>
            </a>

            <!-- Center Desktop Menu -->
            <nav aria-label="Navigasi Utama" class="hidden md:flex items-center relative h-full">
                <div id="desktop-nav-list" class="flex items-center gap-8 relative h-full">
                    <a href="#dashboard"
                       data-nav-target="dashboard"
                       class="nav-link relative inline-flex items-center h-full px-1 text-sm font-semibold text-[#8F0B13] transition-colors duration-200">
                        Dashboard
                    </a>
                    <a href="#tentang-calon"
                       data-nav-target="tentang-calon"
                       class="nav-link relative inline-flex items-center h-full px-1 text-sm font-medium text-[#525866] hover:text-[#8F0B13] transition-colors duration-200">
                        Tentang Calon
                    </a>
                    <a href="#pilih-calon"
                       data-nav-target="pilih-calon"
                       class="nav-link relative inline-flex items-center h-full px-1 text-sm font-medium text-[#525866] hover:text-[#8F0B13] transition-colors duration-200">
                        Pilih Calon
                    </a>

                    <!-- Sliding Active Indicator -->
                    <span id="nav-indicator"
                          class="absolute bottom-0 left-0 h-[3px] rounded-t-full bg-[#8F0B13] pointer-events-none opacity-0"
                          aria-hidden="true"></span>
                </div>
            </nav>

            <!-- Right User Info, Keluar, CTA & Mobile Menu Button -->
            <div class="flex items-center gap-2.5">
                @if ($displayUserName)
                    <span class="hidden lg:inline-flex items-center px-3 py-1.5 rounded-lg bg-[#FDF0F0] border border-[#F1CCCC] text-xs font-semibold text-[#8F0B13]">
                        {{ $displayUserName }}
                    </span>
                @endif

                <form action="{{ route('logout') }}" method="POST" class="hidden sm:block">
                    @csrf
                    <button type="submit"
                            class="inline-flex items-center justify-center px-3.5 py-2.5 rounded-lg border border-[#E5D3D3] text-[#525866] hover:text-[#8F0B13] hover:bg-[#FFF5F5] text-xs font-semibold transition-colors">
                        Keluar
                    </button>
                </form>

                <a href="#pilih-calon"
                   class="inline-flex items-center justify-center px-4 sm:px-5 py-2.5 rounded-lg bg-[#8F0B13] hover:bg-[#75080F] text-white text-xs sm:text-sm font-semibold shadow-sm shadow-red-900/15 transition-all duration-200 hover:-translate-y-0.5">
                    Bilik Suara
                </a>

                <button type="button"
                        id="mobile-menu-toggle"
                        aria-label="Buka menu navigasi"
                        aria-expanded="false"
                        class="md:hidden inline-flex items-center justify-center w-10 h-10 rounded-lg border border-[#E8DADA] text-[#171C26] hover:bg-[#FFF5F5] transition-colors">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <line x1="4" y1="6" x2="20" y2="6"/>
                        <line x1="4" y1="12" x2="20" y2="12"/>
                        <line x1="4" y1="18" x2="20" y2="18"/>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Mobile Dropdown Nav -->
        <div id="mobile-nav-drawer" class="hidden md:hidden border-t border-[#EFE2E2] bg-white px-5 py-3 space-y-1">
            <a href="#dashboard" data-mobile-nav="dashboard" class="mobile-nav-link block px-3 py-2.5 rounded-lg text-sm font-semibold text-[#8F0B13] bg-[#FDF1F1]">
                Dashboard
            </a>
            <a href="#tentang-calon" data-mobile-nav="tentang-calon" class="mobile-nav-link block px-3 py-2.5 rounded-lg text-sm font-medium text-[#525866] hover:bg-[#FFF6F6]">
                Tentang Calon
            </a>
            <a href="#pilih-calon" data-mobile-nav="pilih-calon" class="mobile-nav-link block px-3 py-2.5 rounded-lg text-sm font-medium text-[#525866] hover:bg-[#FFF6F6]">
                Pilih Calon
            </a>
            <div class="pt-2 border-t border-[#F4E6E6]">
                @if ($displayUserName)
                    <div class="px-3 py-2 text-xs font-semibold text-[#8F0B13]">
                        Masuk sebagai: {{ $displayUserName }}
                    </div>
                @endif
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2 rounded-lg text-sm font-semibold text-[#525866] hover:bg-[#FFF6F6]">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main>
        <!-- SECTION 1: DASHBOARD (HERO + 3D CAROUSEL CALON LURAH + 3 LANGKAH) -->
        <section id="dashboard" data-section="dashboard" class="scroll-mt-[72px] bg-gradient-to-b from-[#FFFDFD] via-[#FFF9F9] to-[#FDF2F2] pt-12 pb-16 sm:pt-16 sm:pb-20">
            <div class="max-w-6xl mx-auto px-5 sm:px-6">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-10 items-center">
                    <!-- Hero Copy -->
                    <div class="lg:col-span-6">
                        <div class="reveal reveal-up" data-delay="0">
                            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#FDF0F0] border border-[#F1CCCC] text-[#8F0B13] text-xs font-semibold">
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M9 12l2 2 4-4"/>
                                    <rect x="3" y="4" width="18" height="16" rx="3"/>
                                </svg>
                                {{ $periode?->nama_periode ?? 'Pemilihan Kepala Desa' }}
                            </span>
                        </div>

                        <h1 class="reveal reveal-up mt-6 text-4xl sm:text-5xl lg:text-[3.35rem] font-extrabold text-[#171C26] leading-[1.12] tracking-tight" data-delay="90">
                            Suara Anda<br>
                            Menentukan<br>
                            Arah Perubahan
                        </h1>

                        <p class="reveal reveal-up mt-5 text-[#525866] text-base sm:text-[17px] leading-relaxed max-w-xl" data-delay="180">
                            Penyoblosan adalah wujud nyata kedaulatan rakyat. Kenali setiap calon lurah secara objektif, pahami visi dan misinya, lalu tentukan sikap Anda secara jujur, rahasia, dan bertanggung jawab.
                        </p>

                        <div class="reveal reveal-up mt-8 flex flex-wrap items-center gap-3.5" data-delay="260">
                            <a href="#pilih-calon"
                               class="inline-flex items-center gap-2.5 px-6 py-3.5 rounded-xl bg-[#8F0B13] hover:bg-[#75080F] text-white text-sm font-semibold shadow-md shadow-red-900/15 transition-all duration-200 hover:-translate-y-0.5">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                                    <circle cx="9" cy="7" r="4"/>
                                    <polyline points="16 11 18 13 22 9"/>
                                </svg>
                                Mulai Penyoblosan
                            </a>

                            <a href="#tentang-calon"
                               class="inline-flex items-center px-6 py-3.5 rounded-xl bg-white hover:bg-[#FFF5F5] text-[#171C26] text-sm font-semibold border border-[#DDD0D0] hover:border-[#C8A4A4] transition-all duration-200 hover:-translate-y-0.5">
                                Kenali Calon
                            </a>
                        </div>
                    </div>

                    <!-- Hero Right: 3D Auto-Rotating Candidate Carousel (Tanpa Tombol Next/Prev) -->
                    <div class="lg:col-span-6 reveal reveal-scale" data-delay="160">
                        <div class="rounded-[28px] bg-white/85 border border-[#F0D9D9] px-4 pt-6 pb-5 shadow-[0_18px_45px_rgba(143,11,19,0.08)] overflow-hidden">
                            @if (count($paslonList) > 0)
                                <div id="candidate-3d-carousel" class="relative">
                                    <div class="carousel-3d-stage relative h-[330px] sm:h-[370px] w-full mx-auto">
                                        @foreach ($paslonList as $index => $paslon)
                                            <div data-carousel-slide
                                                 data-slide-index="{{ $index }}"
                                                 class="carousel-3d-card rounded-[22px] overflow-hidden bg-white border-2 border-[#F1D5D5] shadow-xl cursor-pointer select-none">
                                                <img src="{{ $paslon['foto_url'] }}"
                                                     alt="Foto Calon Lurah {{ $paslon['nama_lengkap'] }}"
                                                     class="w-full h-full object-cover object-top">

                                                <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full bg-[#8F0B13]/95 text-white text-[11px] font-bold tracking-wider uppercase shadow">
                                                    Calon {{ $paslon['nomor_label'] }}
                                                </span>

                                                <div class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-black/85 via-black/45 to-transparent p-4 pt-14 text-white">
                                                    <p class="text-base sm:text-lg font-extrabold leading-tight truncate">
                                                        {{ $paslon['nama_lengkap'] }}
                                                    </p>
                                                    <p class="text-[11px] text-red-100 mt-0.5">
                                                        {{ $paslon['tagline'] }}
                                                    </p>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>

                                    <!-- Carousel Dot Indicators Only -->
                                    <div class="mt-4 flex items-center justify-center gap-2" id="carousel-dots">
                                        @foreach ($paslonList as $index => $paslon)
                                            <button type="button"
                                                    data-carousel-dot="{{ $index }}"
                                                    aria-label="Lihat Calon {{ $paslon['nomor_label'] }}"
                                                    class="h-2 rounded-full transition-all duration-300 {{ $index === 0 ? 'w-6 bg-[#8F0B13]' : 'w-2 bg-[#E2CACA]' }}">
                                            </button>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <div class="h-[320px] flex flex-col items-center justify-center text-center p-6 text-[#6B7280]">
                                    <p class="font-bold text-[#171C26]">Belum Ada Data Calon Lurah</p>
                                    <p class="text-xs mt-1">Tambahkan data kandidat melalui panel admin untuk menampilkan foto calon.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- 3 Step Cards -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-5 sm:gap-6 mt-14 sm:mt-16">
                    <!-- Langkah 01 -->
                    <article class="reveal reveal-up bg-white/95 border border-[#EDE0E0] rounded-2xl p-6 shadow-[0_4px_18px_rgba(0,0,0,0.02)] hover:shadow-md hover:border-[#DEC0C0] transition-all duration-300" data-delay="60">
                        <div class="inline-flex items-center gap-2 text-[11px] font-bold tracking-widest uppercase text-[#8F0B13]">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="4" y="4" width="16" height="16" rx="2"/>
                                <line x1="8" y1="9" x2="16" y2="9"/>
                                <line x1="8" y1="13" x2="14" y2="13"/>
                            </svg>
                            Langkah 01
                        </div>
                        <h2 class="mt-3 text-lg font-bold text-[#171C26]">
                            Pelajari Profil Calon
                        </h2>
                        <p class="mt-2 text-sm text-[#525866] leading-relaxed">
                            Bandingkan gagasan, program kerja, serta komitmen visi dan misi setiap kandidat pada seksi Tentang Calon.
                        </p>
                    </article>

                    <!-- Langkah 02 -->
                    <article class="reveal reveal-up bg-white/95 border border-[#EDE0E0] rounded-2xl p-6 shadow-[0_4px_18px_rgba(0,0,0,0.02)] hover:shadow-md hover:border-[#DEC0C0] transition-all duration-300" data-delay="180">
                        <div class="inline-flex items-center gap-2 text-[11px] font-bold tracking-widest uppercase text-[#8F0B13]">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="16" rx="2"/>
                                <path d="M9 12l2 2 4-4"/>
                            </svg>
                            Langkah 02
                        </div>
                        <h2 class="mt-3 text-lg font-bold text-[#171C26]">
                            Tentukan Sikap Anda
                        </h2>
                        <p class="mt-2 text-sm text-[#525866] leading-relaxed">
                            Pilih calon lurah terbaik sesuai hati nurani Anda secara jujur, bebas, dan tanpa paksaan.
                        </p>
                    </article>

                    <!-- Langkah 03 -->
                    <article class="reveal reveal-up bg-white/95 border border-[#EDE0E0] rounded-2xl p-6 shadow-[0_4px_18px_rgba(0,0,0,0.02)] hover:shadow-md hover:border-[#DEC0C0] transition-all duration-300" data-delay="300">
                        <div class="inline-flex items-center gap-2 text-[11px] font-bold tracking-widest uppercase text-[#8F0B13]">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                <path d="M9 12l2 2 4-4"/>
                            </svg>
                            Langkah 03
                        </div>
                        <h2 class="mt-3 text-lg font-bold text-[#171C26]">
                            Kirim Surat Suara
                        </h2>
                        <p class="mt-2 text-sm text-[#525866] leading-relaxed">
                            Pastikan pilihan sudah sesuai sebelum menekan tombol kirim agar suara Anda tercatat sah.
                        </p>
                    </article>
                </div>
            </div>
        </section>

        <!-- SECTION 2: TENTANG CALON (PROFIL CALON LURAH DARI DATABASE) -->
        <section id="tentang-calon" data-section="tentang-calon" class="scroll-mt-[72px] bg-[#FAEEEE] border-y border-[#F2E0E0] py-16 sm:py-20">
            <div class="max-w-6xl mx-auto px-5 sm:px-6">
                <div class="reveal reveal-up max-w-2xl" data-delay="0">
                    <p class="text-xs font-bold text-[#8F0B13] tracking-wide mb-2">
                        Tentang Calon
                    </p>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-[#171C26] tracking-tight">
                        Profil Calon Lurah
                    </h2>
                    <p class="mt-3 text-sm sm:text-base text-[#525866] leading-relaxed">
                        Kenali visi dan misi masing-masing calon lurah sebelum Anda menuju bilik pemungutan suara.
                    </p>
                </div>

                <div class="mt-10 space-y-7 sm:space-y-8">
                    @forelse ($paslonList as $index => $paslon)
                        @php
                            $photoOnLeft = $index % 2 === 1;
                        @endphp
                        <article class="reveal reveal-up bg-white border border-[#EFE1E1] rounded-[26px] p-6 sm:p-10 shadow-[0_10px_30px_rgba(143,11,19,0.04)] hover:shadow-[0_16px_38px_rgba(143,11,19,0.08)] transition-all duration-300"
                                 data-delay="{{ min($index * 100, 240) }}">
                            <div class="flex flex-col-reverse lg:grid lg:grid-cols-12 gap-8 lg:gap-10 items-center">
                                <!-- Info Column -->
                                <div class="{{ $photoOnLeft ? 'lg:col-span-8 lg:order-2' : 'lg:col-span-8 lg:order-1' }} w-full">
                                    <div class="flex items-center gap-3.5">
                                        <span class="w-10 h-10 rounded-full bg-[#8F0B13] text-white font-bold text-sm flex items-center justify-center shrink-0 shadow-sm">
                                            {{ $paslon['nomor_label'] }}
                                        </span>
                                        <div>
                                            <h3 class="text-xl sm:text-2xl font-extrabold text-[#171C26] leading-snug">
                                                {{ $paslon['nama_lengkap'] }}
                                            </h3>
                                            <p class="text-xs sm:text-sm text-[#6B7280] font-medium mt-0.5">
                                                Calon Lurah Nomor Urut {{ $paslon['nomor_label'] }}
                                            </p>
                                        </div>
                                    </div>

                                    <div class="mt-6">
                                        <h4 class="text-sm font-bold text-[#171C26]">
                                            Visi
                                        </h4>
                                        <p class="mt-1.5 text-sm sm:text-[15px] text-[#4B5563] leading-relaxed">
                                            {{ $paslon['visi'] }}
                                        </p>
                                    </div>

                                    <div class="mt-5">
                                        <h4 class="text-sm font-bold text-[#171C26]">
                                            Misi
                                        </h4>
                                        <ul class="mt-2 space-y-2 text-sm sm:text-[15px] text-[#4B5563]">
                                            @foreach ($paslon['misi_list'] as $misiItem)
                                                <li class="flex items-start gap-2.5 leading-relaxed">
                                                    <span class="mt-2 w-1.5 h-1.5 rounded-full bg-[#8F0B13] shrink-0"></span>
                                                    <span>{{ $misiItem }}</span>
                                                </li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>

                                <!-- Portrait Column -->
                                <div class="{{ $photoOnLeft ? 'lg:col-span-4 lg:order-1' : 'lg:col-span-4 lg:order-2' }} flex justify-center w-full">
                                    <div class="w-48 h-48 sm:w-56 sm:h-56 rounded-full p-1.5 bg-white border-2 border-[#E9CACA] shadow-[0_8px_24px_rgba(143,11,19,0.10)] overflow-hidden">
                                        <img src="{{ $paslon['foto_url'] }}"
                                             alt="Foto {{ $paslon['nama_lengkap'] }}"
                                             class="w-full h-full object-cover object-top rounded-full transition-transform duration-500 hover:scale-105">
                                    </div>
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="bg-white border border-[#EFE1E1] rounded-2xl p-8 text-center text-sm text-[#525866]">
                            Belum ada data calon lurah di database kandidat.
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

        <!-- SECTION 3: PILIH CALON & STATISTIK PIE CHART -->
        <section id="pilih-calon" data-section="pilih-calon" class="scroll-mt-[72px] bg-gradient-to-b from-white to-[#FFFBFB] py-16 sm:py-20">
            <div class="max-w-6xl mx-auto px-5 sm:px-6">
                <div class="reveal reveal-up max-w-2xl" data-delay="0">
                    <p class="text-xs font-bold text-[#8F0B13] tracking-wide mb-2">
                        Bilik Suara Digital
                    </p>
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-[#171C26] tracking-tight">
                        Pilih Calon Lurah Anda
                    </h2>
                    <p class="mt-3 text-sm sm:text-base text-[#525866] leading-relaxed">
                        @if ($hasVoted)
                            Terima kasih telah berpartisipasi. Hak suara Anda telah tercatat pada calon pilihan Anda di bawah ini.
                        @else
                            Pilih salah satu calon lurah di bawah ini sesuai hati nurani Anda. Gunakan hak pilih Anda untuk kemajuan desa bersama.
                        @endif
                    </p>
                </div>

                @if (session('success'))
                    <div class="mt-6 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-3.5 text-sm font-medium text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mt-6 rounded-xl border border-red-200 bg-red-50 px-5 py-3.5 text-sm font-medium text-red-800">
                        {{ $errors->first() }}
                    </div>
                @endif

                <!-- Ballot Cards Grid -->
                @php
                    $gridColsClass = count($paslonList) >= 4 ? 'lg:grid-cols-4' : (count($paslonList) === 3 ? 'lg:grid-cols-3' : 'lg:grid-cols-2');
                @endphp
                <div id="ballot-cards-grid" class="grid grid-cols-1 sm:grid-cols-2 {{ $gridColsClass }} gap-5 sm:gap-6 mt-10">
                    @forelse ($paslonList as $index => $paslon)
                        @php
                            $isChosen = $hasVoted && (int) $votedCandidateId === (int) $paslon['id'];
                            $isLockedOut = $hasVoted && ! $isChosen;
                        @endphp
                        <button type="button"
                                data-ballot-card
                                data-choice-key="{{ $paslon['choice_key'] }}"
                                data-candidate-id="{{ $paslon['id'] }}"
                                data-choice-label="Calon {{ $paslon['nomor_label'] }} — {{ $paslon['nama_lengkap'] }}"
                                aria-pressed="{{ $isChosen ? 'true' : 'false' }}"
                                @disabled($hasVoted)
                                class="reveal reveal-up ballot-card {{ $isChosen ? 'is-selected' : '' }} {{ $isLockedOut ? 'opacity-65' : '' }} text-left w-full bg-white border border-[#E6D9D9] rounded-2xl p-6 {{ $hasVoted ? 'cursor-default' : 'cursor-pointer' }} focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8F0B13]"
                                data-delay="{{ min($index * 90, 270) }}">
                            <div class="flex items-center justify-between gap-2">
                                <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#8F0B13] text-white text-[11px] font-bold tracking-wider uppercase">
                                    Calon {{ $paslon['nomor_label'] }}
                                </span>

                                {{-- Saat belum memilih: tampilkan checkbox/radio lingkaran. Saat sudah memilih: hilangkan checkbox dan simpan ceklis hanya di calon yang dipilih --}}
                                <span data-radio-indicator
                                      class="{{ $hasVoted && ! $isChosen ? 'hidden' : ($isChosen ? 'w-7 h-7 rounded-full border-2 border-[#8F0B13] bg-[#8F0B13] flex items-center justify-center shadow-sm' : 'w-6 h-6 rounded-full border-2 border-[#CBD2DC] flex items-center justify-center transition-colors') }}">
                                    <svg class="w-3.5 h-3.5 text-white {{ $isChosen ? '' : 'hidden' }}" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <polyline points="20 6 9 17 4 12"/>
                                    </svg>
                                </span>
                            </div>

                            <div class="flex items-center gap-3.5 my-5">
                                <img src="{{ $paslon['foto_url'] }}"
                                     alt="{{ $paslon['nama_lengkap'] }}"
                                     class="w-14 h-14 rounded-full object-cover object-top border border-[#E8D8D8] shrink-0">
                                <div class="min-w-0">
                                    <h3 class="text-base font-bold text-[#171C26] truncate">
                                        {{ $paslon['nama_lengkap'] }}
                                    </h3>
                                    <p class="text-xs text-[#6B7280] mt-0.5 line-clamp-1">
                                        {{ $paslon['tagline'] }}
                                    </p>
                                </div>
                            </div>

                            <div data-card-footer class="pt-4 border-t border-[#F1E6E6] text-xs font-semibold {{ $isChosen ? 'text-[#8F0B13]' : 'text-[#525866]' }}">
                                @if ($isChosen)
                                    Pilihan Anda (Tercatat)
                                @elseif ($hasVoted)
                                    Calon Nomor Urut {{ $paslon['nomor_label'] }}
                                @else
                                    Pilih Calon {{ $paslon['nomor_label'] }}
                                @endif
                            </div>
                        </button>
                    @empty
                        <div class="col-span-full bg-white border border-[#EDE0E0] rounded-2xl p-8 text-center text-sm text-[#525866]">
                            Belum ada calon lurah yang tersedia untuk dipilih.
                        </div>
                    @endforelse
                </div>

                <!-- Status Pilihan & Submit Bar -->
                <div class="reveal reveal-up mt-6 bg-[#FCFAFA] border border-[#EDE0E0] rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4" data-delay="120">
                    <div>
                        <p class="text-[11px] font-bold tracking-widest uppercase text-[#6B7280]">
                            Status Pilihan
                        </p>
                        <p id="selected-status-text" class="mt-1 text-sm sm:text-base font-bold text-[#171C26]">
                            @if ($hasVoted && $votedPaslon)
                                Pilihan tercatat: Calon {{ $votedPaslon['nomor_label'] }} — {{ $votedPaslon['nama_lengkap'] }}
                            @elseif ($hasVoted)
                                Pilihan Anda sudah tercatat di sistem.
                            @else
                                Pilihan aktif: Belum ada calon dipilih
                            @endif
                        </p>
                    </div>

                    @if (! $hasVoted)
                        <button type="button"
                                id="open-confirm-modal-btn"
                                disabled
                                class="inline-flex items-center justify-center gap-2.5 px-6 py-3.5 rounded-xl bg-[#8F0B13] hover:bg-[#75080F] text-white text-sm font-semibold shadow-md shadow-red-900/15 transition-all duration-200 hover:-translate-y-0.5 active:scale-[0.99] shrink-0 disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:translate-y-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                                <path d="M9 12l2 2 4-4"/>
                            </svg>
                            Kirim Pilihan Saya
                        </button>
                    @else
                        <span id="voted-badge-pill" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-bold shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="20 6 9 17 4 12"/>
                            </svg>
                            Suara Sudah Tercatat
                        </span>
                    @endif
                </div>

                <!-- STATISTIK PIE CHART PEROLEHAN SUARA -->
                <div id="statistik-suara" class="reveal reveal-up mt-12 bg-white border border-[#EFE1E1] rounded-[26px] p-6 sm:p-9 shadow-[0_10px_30px_rgba(143,11,19,0.05)]" data-delay="140">
                    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-3 mb-7">
                        <div>
                            <p class="text-xs font-bold text-[#8F0B13] tracking-wide mb-1.5">
                                Statistik Pemilihan
                            </p>
                            <h3 class="text-2xl sm:text-3xl font-extrabold text-[#171C26] tracking-tight">
                                Perolehan Suara Calon Lurah
                            </h3>
                            <p class="mt-1 text-sm text-[#525866]">
                                Distribusi suara masuk secara real-time berdasarkan pilihan pemilih.
                            </p>
                        </div>

                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-[#FDF0F0] border border-[#F1CCCC] text-xs sm:text-sm font-bold text-[#8F0B13] shrink-0">
                            <span>Total Suara Masuk:</span>
                            <span id="total-votes-count">{{ $totalVotes }}</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
                        <!-- Pie Chart Canvas -->
                        <div class="lg:col-span-5 flex flex-col items-center justify-center">
                            <div class="relative w-64 h-64 sm:w-72 sm:h-72 flex items-center justify-center">
                                <canvas id="votes-pie-chart" class="{{ $totalVotes === 0 ? 'hidden' : '' }}"></canvas>
                                <div id="pie-empty-state" class="{{ $totalVotes > 0 ? 'hidden' : 'flex' }} w-56 h-56 rounded-full border-4 border-dashed border-[#E8D5D5] bg-[#FFF9F9] flex-col items-center justify-center text-center p-6">
                                    <span class="text-sm font-bold text-[#171C26]">Belum Ada Suara</span>
                                    <span class="text-xs text-[#6B7280] mt-1">Grafik pie akan muncul setelah suara pertama masuk.</span>
                                </div>
                            </div>
                        </div>

                        <!-- Breakdown Legend List -->
                        <div id="vote-stats-legend" class="lg:col-span-7 space-y-4">
                            @foreach ($paslonList as $paslon)
                                <div data-stat-row="{{ $paslon['id'] }}" class="rounded-2xl border border-[#F1E4E4] bg-[#FFFCFC] p-4">
                                    <div class="flex items-center justify-between gap-3 mb-2">
                                        <div class="flex items-center gap-3 min-w-0">
                                            <span class="w-3.5 h-3.5 rounded-full shrink-0" style="background-color: {{ $paslon['color'] }};"></span>
                                            <span class="text-sm font-bold text-[#171C26] truncate">
                                                Calon {{ $paslon['nomor_label'] }} — {{ $paslon['nama_lengkap'] }}
                                            </span>
                                        </div>
                                        <span data-stat-count class="text-xs sm:text-sm font-extrabold text-[#8F0B13] shrink-0">
                                            {{ $paslon['votes_count'] }} suara ({{ $paslon['percentage'] }}%)
                                        </span>
                                    </div>
                                    <div class="w-full h-2.5 rounded-full bg-[#F3E5E5] overflow-hidden">
                                        <div data-stat-bar
                                             class="h-full rounded-full transition-all duration-700"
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
    <footer class="bg-[#880810] text-white py-5">
        <div class="max-w-6xl mx-auto px-5 sm:px-6 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs sm:text-sm">
            <div class="inline-flex items-center gap-2 font-semibold">
                <svg class="w-4 h-4 text-red-200" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                    <circle cx="9" cy="7" r="4"/>
                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>
                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>
                </svg>
                <span>SuaraKita — Portal Penyoblosan Merah Putih</span>
            </div>
            <p class="text-red-100/90 text-center sm:text-right">
                Langsung, Umum, Bebas, Rahasia, Jujur, dan Adil.
            </p>
        </div>
    </footer>

    <!-- CONFIRMATION & ANIMATION MODAL -->
    <div id="vote-confirm-modal"
         class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/50 backdrop-blur-xs p-4"
         role="dialog"
         aria-modal="true"
         aria-labelledby="modal-title">
        <div class="bg-white border border-[#EFE1E1] rounded-2xl max-w-md w-full p-6 sm:p-7 shadow-2xl transform transition-all duration-200">
            <!-- State 1: Konfirmasi Pilihan -->
            <div id="modal-confirm-state">
                <div class="w-12 h-12 rounded-xl bg-[#FDF0F0] text-[#8F0B13] flex items-center justify-center mb-4">
                    <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                        <path d="M9 12l2 2 4-4"/>
                    </svg>
                </div>

                <h3 id="modal-title" class="text-xl font-extrabold text-[#171C26]">
                    Konfirmasi Surat Suara
                </h3>
                <p class="mt-2 text-sm text-[#525866] leading-relaxed">
                    Pastikan pilihan calon lurah Anda sudah sesuai sebelum dikirim. Pilihan Anda:
                </p>

                <div id="modal-choice-box" class="mt-4 rounded-xl bg-[#FFF6F6] border border-[#EED3D3] px-4 py-3 text-sm font-bold text-[#8F0B13]">
                    Belum ada calon dipilih
                </div>

                <div id="modal-error-box" class="hidden mt-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-xs font-semibold text-red-700"></div>

                @auth('pemilih')
                    <form id="real-vote-form" action="{{ route('voting.store') }}" method="POST" class="mt-6 flex items-center justify-end gap-3">
                        @csrf
                        <input type="hidden" name="id_kandidat" id="form-id-kandidat" value="">
                        <button type="button"
                                data-close-modal
                                class="px-4 py-2.5 rounded-xl border border-[#DDD0D0] text-sm font-semibold text-[#525866] hover:bg-gray-50 transition-colors">
                            Batal
                        </button>
                        <button type="submit"
                                id="confirm-submit-btn"
                                class="px-5 py-2.5 rounded-xl bg-[#8F0B13] hover:bg-[#75080F] text-white text-sm font-semibold shadow-sm transition-colors">
                            Ya, Kirim Suara
                        </button>
                    </form>
                @else
                    <p class="mt-4 text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-xl px-4 py-3">
                        Anda sedang masuk sebagai Admin. Pengiriman suara resmi hanya dapat dilakukan menggunakan akun Pemilih (NIK).
                    </p>
                    <div class="mt-5 flex items-center justify-end gap-3">
                        <button type="button"
                                data-close-modal
                                class="px-4 py-2.5 rounded-xl border border-[#DDD0D0] text-sm font-semibold text-[#525866] hover:bg-gray-50 transition-colors">
                            Tutup
                        </button>
                        <a href="{{ route('admin.dashboard') }}"
                           class="px-5 py-2.5 rounded-xl bg-[#8F0B13] hover:bg-[#75080F] text-white text-sm font-semibold shadow-sm transition-colors">
                            Ke Panel Admin
                        </a>
                    </div>
                @endauth
            </div>

            <!-- State 2: Animasi Memutar (Loading) -->
            <div id="modal-loading-state" class="hidden py-8 text-center">
                <div class="w-20 h-20 mx-auto rounded-full border-4 border-[#F4D9D9] border-t-[#8F0B13] vote-spinner-ring"></div>
                <h4 class="mt-5 text-lg font-extrabold text-[#171C26]">
                    Mengirim Pilihan Anda...
                </h4>
                <p class="mt-1.5 text-sm text-[#525866]">
                    Mohon tunggu sebentar, suara Anda sedang dicatat secara aman.
                </p>
            </div>

            <!-- State 3: Muncul Ceklis Sukses -->
            <div id="modal-success-state" class="hidden py-6 text-center">
                <div class="w-20 h-20 mx-auto rounded-full bg-emerald-50 border-2 border-emerald-500 text-emerald-600 flex items-center justify-center vote-check-pop">
                    <svg class="w-10 h-10" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <polyline class="vote-check-path" points="5 13 10 18 20 6"/>
                    </svg>
                </div>
                <h4 class="mt-5 text-xl font-extrabold text-[#171C26]">
                    Pilihan Berhasil Dicatat!
                </h4>
                <p id="modal-success-candidate" class="mt-2 text-sm font-semibold text-[#8F0B13]"></p>
                <button type="button"
                        id="modal-done-btn"
                        class="mt-6 px-6 py-2.5 rounded-xl bg-[#8F0B13] hover:bg-[#75080F] text-white text-sm font-semibold shadow-sm transition-colors">
                    Selesai
                </button>
            </div>
        </div>
    </div>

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
                    link.classList.toggle('text-[#8F0B13]', isActive);
                    link.classList.toggle('font-semibold', isActive);
                    link.classList.toggle('text-[#525866]', !isActive);
                    link.classList.toggle('font-medium', !isActive);
                    if (isActive) {
                        link.setAttribute('aria-current', 'page');
                    } else {
                        link.removeAttribute('aria-current');
                    }
                });

                mobileNavLinks.forEach((link) => {
                    const isActive = link.dataset.mobileNav === targetId;
                    link.classList.toggle('text-[#8F0B13]', isActive);
                    link.classList.toggle('bg-[#FDF1F1]', isActive);
                    link.classList.toggle('font-semibold', isActive);
                    link.classList.toggle('text-[#525866]', !isActive);
                    link.classList.toggle('font-medium', !isActive);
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
                    navbar.classList.toggle('shadow-md', scrollY > 12);
                    navbar.classList.toggle('shadow-red-950/5', scrollY > 12);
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

            window.addEventListener('resize', () => {
                moveNavIndicator(activeSectionId);
            });

            // Smooth anchor scrolling with header offset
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

                    window.scrollTo({
                        top: Math.max(0, targetTop),
                        behavior: 'smooth',
                    });

                    const sectionId = targetEl.dataset.section;
                    if (sectionId) {
                        activeSectionId = sectionId;
                        moveNavIndicator(sectionId);
                    }

                    if (mobileDrawer && !mobileDrawer.classList.contains('hidden')) {
                        mobileDrawer.classList.add('hidden');
                        mobileToggle?.setAttribute('aria-expanded', 'false');
                    }
                });
            });

            mobileToggle?.addEventListener('click', () => {
                const isHidden = mobileDrawer.classList.toggle('hidden');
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
                        window.setTimeout(() => {
                            el.classList.add('is-visible');
                        }, delay);
                        observer.unobserve(el);
                    });
                }, {
                    threshold: 0.12,
                    rootMargin: '0px 0px -30px 0px',
                });

                revealElements.forEach((el) => revealObserver.observe(el));
            }

            // 3D Auto-Rotating Candidate Carousel (Tanpa Tombol Next/Prev)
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
                            if (offset > total / 2) {
                                offset -= total;
                            } else if (offset < -total / 2) {
                                offset += total;
                            }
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

                    dots.forEach((dot, idx) => {
                        const isActive = idx === currentSlide;
                        dot.classList.toggle('w-6', isActive);
                        dot.classList.toggle('bg-[#8F0B13]', isActive);
                        dot.classList.toggle('w-2', !isActive);
                        dot.classList.toggle('bg-[#E2CACA]', !isActive);
                    });
                }

                function goToSlide(index) {
                    currentSlide = (index + slides.length) % slides.length;
                    render3DCarousel();
                }

                function startAutoRotate() {
                    if (slides.length <= 1) {
                        return;
                    }
                    stopAutoRotate();
                    carouselTimer = window.setInterval(() => {
                        goToSlide(currentSlide + 1);
                    }, 2800);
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
                if (!stats) {
                    return;
                }

                const totalVotes = Number(stats.total_votes || 0);
                if (totalVotesCountEl) {
                    totalVotesCountEl.textContent = String(totalVotes);
                }

                stats.items.forEach((item) => {
                    const row = document.querySelector(`[data-stat-row="${item.id}"]`);
                    if (!row) {
                        return;
                    }
                    const countEl = row.querySelector('[data-stat-count]');
                    const barEl = row.querySelector('[data-stat-bar]');
                    if (countEl) {
                        countEl.textContent = `${item.votes_count} suara (${item.percentage}%)`;
                    }
                    if (barEl) {
                        barEl.style.width = `${item.percentage}%`;
                    }
                });

                if (totalVotes === 0) {
                    pieCanvas?.classList.add('hidden');
                    pieEmptyState?.classList.remove('hidden');
                    pieEmptyState?.classList.add('flex');
                    return;
                }

                pieCanvas?.classList.remove('hidden');
                pieEmptyState?.classList.add('hidden');
                pieEmptyState?.classList.remove('flex');

                if (typeof Chart === 'undefined' || !pieCanvas) {
                    return;
                }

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
                                legend: {
                                    display: false,
                                },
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

            let selectedChoice = {
                candidateId: '',
                label: '',
            };

            function selectBallotCard(card) {
                if (hasVoted) {
                    return;
                }

                ballotCards.forEach((item) => {
                    const isSelected = item === card;
                    item.classList.toggle('is-selected', isSelected);
                    item.setAttribute('aria-pressed', String(isSelected));

                    const indicator = item.querySelector('[data-radio-indicator]');
                    const checkIcon = indicator?.querySelector('svg');
                    if (indicator && checkIcon) {
                        indicator.classList.toggle('border-[#8F0B13]', isSelected);
                        indicator.classList.toggle('bg-[#8F0B13]', isSelected);
                        indicator.classList.toggle('border-[#CBD2DC]', !isSelected);
                        checkIcon.classList.toggle('hidden', !isSelected);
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

            ballotCards.forEach((card) => {
                card.addEventListener('click', () => selectBallotCard(card));
            });

            function lockCardsAfterVote(votedCandidateId, votedLabel) {
                hasVoted = true;

                ballotCards.forEach((item) => {
                    const isChosen = String(item.dataset.candidateId) === String(votedCandidateId);
                    item.disabled = true;
                    item.classList.remove('cursor-pointer');
                    item.classList.add('cursor-default');
                    item.classList.toggle('is-selected', isChosen);
                    item.classList.toggle('opacity-65', !isChosen);
                    item.setAttribute('aria-pressed', String(isChosen));

                    const indicator = item.querySelector('[data-radio-indicator]');
                    const checkIcon = indicator?.querySelector('svg');
                    const footerEl = item.querySelector('[data-card-footer]');

                    if (indicator && checkIcon) {
                        if (isChosen) {
                            indicator.className = 'w-7 h-7 rounded-full border-2 border-[#8F0B13] bg-[#8F0B13] flex items-center justify-center shadow-sm';
                            checkIcon.classList.remove('hidden');
                        } else {
                            indicator.classList.add('hidden');
                        }
                    }

                    if (footerEl && isChosen) {
                        footerEl.classList.remove('text-[#525866]');
                        footerEl.classList.add('text-[#8F0B13]');
                        footerEl.textContent = 'Pilihan Anda (Tercatat)';
                    }
                });

                if (statusText && votedLabel) {
                    statusText.textContent = `Pilihan tercatat: ${votedLabel}`;
                }

                if (openModalBtn) {
                    openModalBtn.classList.add('hidden');
                }
            }

            function setModalStep(step) {
                modalConfirmState?.classList.toggle('hidden', step !== 'confirm');
                modalLoadingState?.classList.toggle('hidden', step !== 'loading');
                modalSuccessState?.classList.toggle('hidden', step !== 'success');
            }

            function openModal() {
                if (!modal || hasVoted || selectedChoice.candidateId === '') {
                    return;
                }
                setModalStep('confirm');
                modalErrorBox?.classList.add('hidden');
                if (modalChoiceBox) {
                    modalChoiceBox.textContent = selectedChoice.label;
                }
                if (formCandidateInput) {
                    formCandidateInput.value = selectedChoice.candidateId;
                }
                if (confirmSubmitBtn) {
                    confirmSubmitBtn.disabled = selectedChoice.candidateId === '';
                }
                modal.classList.remove('hidden');
                modal.classList.add('flex');
            }

            function closeModal() {
                if (!modal) {
                    return;
                }
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            }

            openModalBtn?.addEventListener('click', openModal);

            modal?.querySelectorAll('[data-close-modal]').forEach((btn) => {
                btn.addEventListener('click', closeModal);
            });

            modalDoneBtn?.addEventListener('click', closeModal);

            modal?.addEventListener('click', (event) => {
                if (event.target === modal && !modalLoadingState?.classList.contains('hidden')) {
                    return;
                }
                if (event.target === modal) {
                    closeModal();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && modal && !modal.classList.contains('hidden')) {
                    if (modalLoadingState?.classList.contains('hidden')) {
                        closeModal();
                    }
                }
            });

            // AJAX Vote Submission with Spinning -> Checkmark Animation
            realVoteForm?.addEventListener('submit', async (event) => {
                event.preventDefault();
                if (hasVoted || selectedChoice.candidateId === '') {
                    return;
                }

                setModalStep('loading');
                modalErrorBox?.classList.add('hidden');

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
                        body: JSON.stringify({
                            id_kandidat: Number(selectedChoice.candidateId),
                        }),
                    });

                    const data = await response.json().catch(() => ({}));

                    // Pastikan animasi memutar terlihat minimal 850ms agar transisi terasa halus
                    const elapsed = Date.now() - submitStart;
                    if (elapsed < 850) {
                        await new Promise((resolve) => window.setTimeout(resolve, 850 - elapsed));
                    }

                    if (!response.ok || !data.success) {
                        setModalStep('confirm');
                        if (modalErrorBox) {
                            modalErrorBox.textContent = data.message || 'Gagal mencatat suara. Silakan coba lagi.';
                            modalErrorBox.classList.remove('hidden');
                        }
                        return;
                    }

                    if (modalSuccessCandidate) {
                        modalSuccessCandidate.textContent = selectedChoice.label;
                    }
                    setModalStep('success');
                    lockCardsAfterVote(data.voted_kandidat_id || selectedChoice.candidateId, selectedChoice.label);
                    if (data.stats) {
                        renderOrUpdatePieChart(data.stats);
                    }
                } catch (err) {
                    setModalStep('confirm');
                    if (modalErrorBox) {
                        modalErrorBox.textContent = 'Terjadi gangguan koneksi saat mengirim suara.';
                        modalErrorBox.classList.remove('hidden');
                    }
                }
            });
        });
    </script>
</body>
</html>
