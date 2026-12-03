<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bilik Suara | SuaraKita</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
        .vote-option.is-selected {
            border-color: #8F0B13;
            background-color: #FFF6F6;
            box-shadow: 0 12px 28px rgba(143, 11, 19, 0.12);
        }
    </style>
</head>
<body class="antialiased flex flex-col min-h-screen">

    @php
        $pemilih = auth('pemilih')->user();
    @endphp

    <header class="bg-white/95 backdrop-blur-md border-b border-[#EFE2E2] sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-5 sm:px-6 h-[72px] flex items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="inline-flex items-center gap-2.5">
                <span class="w-9 h-9 rounded-lg bg-[#8F0B13] text-white flex items-center justify-center shadow-sm">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>
                        <circle cx="9" cy="7" r="4"/>
                        <polyline points="16 11 18 13 22 9"/>
                    </svg>
                </span>
                <span class="text-lg font-extrabold tracking-tight">
                    Suara<span class="text-[#8F0B13]">Kita</span>
                </span>
            </a>

            <div class="flex items-center gap-3">
                @if ($pemilih)
                    <div class="hidden sm:block text-right">
                        <p class="text-xs font-bold text-[#171C26]">{{ $pemilih->nama_lengkap }}</p>
                        <p class="text-[11px] text-[#6B7280]">NIK: {{ $pemilih->nik }}</p>
                    </div>
                @endif

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit"
                            class="px-4 py-2 rounded-lg border border-[#E5D3D3] text-xs sm:text-sm font-semibold text-[#8F0B13] hover:bg-[#FFF5F5] transition">
                        Keluar
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-6xl w-full mx-auto px-5 sm:px-6 py-10 sm:py-14">
        <div class="max-w-2xl mb-8">
            <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-[#FDF0F0] border border-[#F1CCCC] text-[#8F0B13] text-xs font-semibold">
                {{ $periode?->nama_periode ?? 'Bilik Suara Digital' }}
            </span>
            <h1 class="mt-4 text-3xl sm:text-4xl font-extrabold tracking-tight text-[#171C26]">
                Pilih Surat Suara Anda
            </h1>
            <p class="mt-2 text-sm sm:text-base text-[#525866]">
                Silakan pilih satu pasangan calon di bawah ini, lalu tekan tombol kirim. Hak suara hanya dapat digunakan satu kali.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-3.5 text-sm font-medium text-red-700">
                {{ $errors->first() }}
            </div>
        @endif

        <form id="official-voting-form" action="{{ route('voting.store') }}" method="POST">
            @csrf
            <input type="hidden" name="id_kandidat" id="selected-kandidat-id" value="">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse ($kandidat as $index => $item)
                    @php
                        $nomorLabel = str_pad((string) ($item->no_urut ?: ($index + 1)), 2, '0', STR_PAD_LEFT);
                        $fotoUrl = $item->foto
                            ? asset('storage/'.ltrim((string) $item->foto, '/'))
                            : asset($index % 2 === 0 ? 'images/paslon-1.jpg' : 'images/paslon-2.jpg');
                    @endphp
                    <button type="button"
                            data-vote-card
                            data-kandidat-id="{{ $item->id }}"
                            data-kandidat-label="Paslon {{ $nomorLabel }} — {{ $item->nama_kandidat }}"
                            class="vote-option text-left bg-white border border-[#E6D9D9] rounded-2xl p-6 transition-all duration-200 hover:-translate-y-1 focus:outline-none focus-visible:ring-2 focus-visible:ring-[#8F0B13]">
                        <div class="flex items-center justify-between gap-2 mb-5">
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-[#8F0B13] text-white text-[11px] font-bold tracking-wider uppercase">
                                Paslon {{ $nomorLabel }}
                            </span>
                            <span data-check-ring class="w-6 h-6 rounded-full border-2 border-[#CBD2DC] flex items-center justify-center">
                                <svg class="w-3.5 h-3.5 text-white hidden" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                    <polyline points="20 6 9 17 4 12"/>
                                </svg>
                            </span>
                        </div>

                        <div class="flex items-center gap-4 mb-4">
                            <img src="{{ $fotoUrl }}"
                                 alt="{{ $item->nama_kandidat }}"
                                 class="w-16 h-16 rounded-full object-cover object-top border border-[#E8D8D8] shrink-0">
                            <div>
                                <h2 class="text-lg font-extrabold text-[#171C26] leading-snug">
                                    {{ $item->nama_kandidat }}
                                </h2>
                                <p class="text-xs text-[#6B7280] mt-0.5">
                                    Nomor Urut {{ $nomorLabel }}
                                </p>
                            </div>
                        </div>

                        @if ($item->visi)
                            <p class="text-xs text-[#4B5563] line-clamp-3 leading-relaxed border-t border-[#F2E7E7] pt-3">
                                <span class="font-bold text-[#171C26]">Visi:</span> {{ $item->visi }}
                            </p>
                        @endif
                    </button>
                @empty
                    <div class="col-span-full bg-white border border-[#EDE0E0] rounded-2xl p-8 text-center text-sm text-[#525866]">
                        Belum ada pasangan calon terdaftar pada periode pemilihan aktif.
                    </div>
                @endforelse
            </div>

            <div class="mt-8 bg-white border border-[#EDE0E0] rounded-2xl p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 shadow-sm">
                <div>
                    <p class="text-[11px] font-bold tracking-widest uppercase text-[#6B7280]">
                        Status Pilihan
                    </p>
                    <p id="official-status-text" class="mt-1 text-sm sm:text-base font-bold text-[#171C26]">
                        Belum ada pasangan calon dipilih
                    </p>
                </div>

                <button type="submit"
                        id="official-submit-btn"
                        disabled
                        class="px-6 py-3.5 rounded-xl bg-[#8F0B13] hover:bg-[#75080F] text-white text-sm font-semibold shadow-md transition disabled:opacity-50 disabled:cursor-not-allowed">
                    Kirim Pilihan Saya
                </button>
            </div>
        </form>
    </main>

    <footer class="bg-[#880810] text-white py-4 text-center text-xs sm:text-sm">
        SuaraKita — Langsung, Umum, Bebas, Rahasia, Jujur, dan Adil.
    </footer>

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
                            ring.classList.toggle('border-[#8F0B13]', active);
                            ring.classList.toggle('bg-[#8F0B13]', active);
                            ring.classList.toggle('border-[#CBD2DC]', !active);
                            icon.classList.toggle('hidden', !active);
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
