<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SuaraKita</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="min-h-screen bg-cover bg-center bg-no-repeat"
      style="background-image: linear-gradient(90deg, rgba(100,0,0,.68), rgba(120,0,0,.2)), url('{{ asset("images/login-bg.png") }}');">

    @php
        $initialTab = old('login_mode') === 'admin' || str_contains((string) old('login', ''), '@')
            ? 'admin'
            : 'pemilih';
    @endphp

    <main class="min-h-screen flex items-center justify-end p-5 md:p-12">
        <section class="w-full max-w-md bg-white/95 backdrop-blur-sm rounded-2xl shadow-2xl p-7 md:p-9 border border-red-100">

            <div class="text-center mb-6">
                <h1 class="text-4xl font-extrabold text-red-700 tracking-tight">
                    Suara<span class="text-gray-900">Kita</span>
                </h1>
                <p class="text-gray-500 text-sm mt-1.5">
                    Sistem Pemilihan Digital Merah Putih
                </p>
                <div class="w-16 h-1 bg-red-700 mx-auto mt-4 rounded-full"></div>
            </div>

            <!-- Mode Tabs: Pemilih (NIK) vs Admin (Email) -->
            <div class="grid grid-cols-2 gap-1.5 p-1 bg-red-50/80 border border-red-100 rounded-xl mb-6" role="tablist" aria-label="Pilih jenis login">
                <button type="button"
                        id="tab-btn-pemilih"
                        data-tab="pemilih"
                        role="tab"
                        aria-selected="{{ $initialTab === 'pemilih' ? 'true' : 'false' }}"
                        class="tab-btn py-2.5 px-3 rounded-lg text-xs sm:text-sm font-bold transition-all">
                    Pemilih (NIK)
                </button>
                <button type="button"
                        id="tab-btn-admin"
                        data-tab="admin"
                        role="tab"
                        aria-selected="{{ $initialTab === 'admin' ? 'true' : 'false' }}"
                        class="tab-btn py-2.5 px-3 rounded-lg text-xs sm:text-sm font-bold transition-all">
                    Admin (Email)
                </button>
            </div>

            @if (session('success'))
                <div class="mb-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-medium text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- FORM PEMILIH (LOGIN VIA NIK) -->
            <div id="panel-pemilih" class="{{ $initialTab === 'pemilih' ? '' : 'hidden' }}">
                <div class="mb-5">
                    <h2 class="text-xl font-bold text-gray-800">
                        Masuk Pemilih
                    </h2>
                    <p class="text-gray-500 text-sm mt-1">
                        Masukkan 16 digit NIK yang terdaftar pada DPT periode aktif untuk menuju bilik suara.
                    </p>
                </div>

                <form action="{{ route('login.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="login_mode" value="pemilih">

                    <div class="mb-6">
                        <label for="nik-input" class="block text-sm font-semibold text-gray-700 mb-2">
                            NIK (Nomor Induk Kependudukan)
                        </label>
                        <input
                            id="nik-input"
                            type="text"
                            name="login"
                            inputmode="numeric"
                            pattern="[0-9]*"
                            maxlength="16"
                            value="{{ $initialTab === 'pemilih' ? old('login') : '' }}"
                            placeholder="Contoh: 3201012345670001"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-600 focus:border-red-600 tracking-wide"
                        >
                        <p class="mt-2 text-xs text-gray-500">
                            Login pemilih tidak memerlukan password, cukup NIK terdaftar.
                        </p>
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-red-700 hover:bg-red-800 text-white font-bold py-3 rounded-xl transition duration-200 shadow-md"
                    >
                        Masuk dengan NIK
                    </button>
                </form>
            </div>

            <!-- FORM ADMIN (LOGIN VIA EMAIL & PASSWORD) -->
            <div id="panel-admin" class="{{ $initialTab === 'admin' ? '' : 'hidden' }}">
                <div class="mb-5">
                    <h2 class="text-xl font-bold text-gray-800">
                        Masuk Panitia / Admin
                    </h2>
                    <p class="text-gray-500 text-sm mt-1">
                        Gunakan email dan password akun panitia untuk mengelola pemilihan.
                    </p>
                </div>

                <form action="{{ route('login.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="login_mode" value="admin">

                    <div class="mb-4">
                        <label for="email-input" class="block text-sm font-semibold text-gray-700 mb-2">
                            Email Admin
                        </label>
                        <input
                            id="email-input"
                            type="email"
                            name="login"
                            value="{{ $initialTab === 'admin' ? old('login') : '' }}"
                            placeholder="Masukkan email admin"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-600 focus:border-red-600"
                        >
                    </div>

                    <div class="mb-6">
                        <label for="password-input" class="block text-sm font-semibold text-gray-700 mb-2">
                            Password
                        </label>
                        <input
                            id="password-input"
                            type="password"
                            name="password"
                            placeholder="Masukkan password"
                            required
                            class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-red-600 focus:border-red-600"
                        >
                    </div>

                    <button
                        type="submit"
                        class="w-full bg-red-700 hover:bg-red-800 text-white font-bold py-3 rounded-xl transition duration-200 shadow-md"
                    >
                        Masuk sebagai Admin
                    </button>

                    <a
                        href="{{ route('admin.register') }}"
                        class="block w-full text-center border border-red-700 text-red-700 hover:bg-red-50 font-bold py-3 rounded-xl transition duration-200 mt-3"
                    >
                        Buat Akun Admin
                    </a>
                </form>
            </div>

            <div class="mt-6 pt-5 border-t border-gray-100 text-center text-xs text-gray-400">
                <span>&copy; 2026 SuaraKita. Semua Hak Dilindungi.</span>
            </div>

        </section>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tabButtons = Array.from(document.querySelectorAll('.tab-btn'));
            const panelPemilih = document.getElementById('panel-pemilih');
            const panelAdmin = document.getElementById('panel-admin');
            const nikInput = document.getElementById('nik-input');
            let currentTab = '{{ $initialTab }}';

            function setActiveTab(tab) {
                currentTab = tab;

                tabButtons.forEach((btn) => {
                    const isActive = btn.dataset.tab === tab;
                    btn.setAttribute('aria-selected', String(isActive));
                    btn.classList.toggle('bg-red-700', isActive);
                    btn.classList.toggle('text-white', isActive);
                    btn.classList.toggle('shadow-sm', isActive);
                    btn.classList.toggle('text-red-800', !isActive);
                    btn.classList.toggle('hover:bg-red-100/70', !isActive);
                });

                panelPemilih.classList.toggle('hidden', tab !== 'pemilih');
                panelAdmin.classList.toggle('hidden', tab !== 'admin');
            }

            setActiveTab(currentTab);

            tabButtons.forEach((btn) => {
                btn.addEventListener('click', () => setActiveTab(btn.dataset.tab));
            });

            nikInput?.addEventListener('input', () => {
                nikInput.value = nikInput.value.replace(/\D/g, '').slice(0, 16);
            });
        });
    </script>
</body>
</html>
