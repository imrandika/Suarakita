<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SuaraKita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        :root {
            --sk-red: #8F0B13;
            --sk-red-dark: #75080F;
        }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .login-card {
            max-width: 440px;
            width: 100%;
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(8px);
            border: 1px solid #f3d6d8;
            border-radius: 1.25rem;
        }
        .brand-divider {
            width: 64px;
            height: 4px;
            background-color: var(--sk-red);
            border-radius: 999px;
        }
        .sk-tab-wrap {
            background-color: #fdf2f2;
            border: 1px solid #f5d0d2;
            border-radius: 0.75rem;
            padding: 0.25rem;
        }
        .sk-tab-btn {
            border: 0;
            border-radius: 0.6rem;
            font-weight: 700;
            font-size: 0.875rem;
            padding: 0.6rem 0.75rem;
            color: var(--sk-red);
            background: transparent;
            transition: all 0.2s ease;
        }
        .sk-tab-btn.active {
            background-color: var(--sk-red);
            color: #fff;
            box-shadow: 0 2px 8px rgba(143, 11, 19, 0.2);
        }
        .btn-sk-primary {
            background-color: var(--sk-red);
            border-color: var(--sk-red);
            color: #fff;
            font-weight: 700;
        }
        .btn-sk-primary:hover {
            background-color: var(--sk-red-dark);
            border-color: var(--sk-red-dark);
            color: #fff;
        }
        .btn-sk-outline {
            border-color: var(--sk-red);
            color: var(--sk-red);
            font-weight: 700;
        }
        .btn-sk-outline:hover {
            background-color: #fdf2f2;
            border-color: var(--sk-red);
            color: var(--sk-red-dark);
        }
        .form-control:focus {
            border-color: var(--sk-red);
            box-shadow: 0 0 0 0.2rem rgba(143, 11, 19, 0.15);
        }
    </style>
</head>
<body style="background-image: linear-gradient(90deg, rgba(100,0,0,.68), rgba(120,0,0,.2)), url('{{ asset("images/login-bg.png") }}');">

    @php
        $initialTab = old('login_mode') === 'admin' || str_contains((string) old('login', ''), '@')
            ? 'admin'
            : 'pemilih';
    @endphp

    <main class="min-vh-100 d-flex align-items-center justify-content-center justify-content-md-end p-3 p-md-5">
        <section class="login-card shadow-lg p-4 p-md-5">
            <div class="text-center mb-4">
                <h1 class="fw-bolder mb-1" style="font-size: 2.25rem; letter-spacing: -0.02em;">
                    <span style="color: #8F0B13;">Suara</span><span class="text-dark">Kita</span>
                </h1>
                <p class="text-secondary small mb-0">Sistem Pemilihan Digital Merah Putih</p>
                <div class="brand-divider mx-auto mt-3"></div>
            </div>

            <!-- Mode Tabs: Pemilih (NIK) vs Admin (Email) -->
            <div class="sk-tab-wrap row g-1 mb-4" role="tablist" aria-label="Pilih jenis login">
                <div class="col-6 d-grid">
                    <button type="button"
                            id="tab-btn-pemilih"
                            data-tab="pemilih"
                            role="tab"
                            aria-selected="{{ $initialTab === 'pemilih' ? 'true' : 'false' }}"
                            class="sk-tab-btn {{ $initialTab === 'pemilih' ? 'active' : '' }}">
                        Pemilih (NIK)
                    </button>
                </div>
                <div class="col-6 d-grid">
                    <button type="button"
                            id="tab-btn-admin"
                            data-tab="admin"
                            role="tab"
                            aria-selected="{{ $initialTab === 'admin' ? 'true' : 'false' }}"
                            class="sk-tab-btn {{ $initialTab === 'admin' ? 'active' : '' }}">
                        Admin (Email)
                    </button>
                </div>
            </div>

            @if (session('success'))
                <div class="alert alert-success py-2 px-3 small fw-medium rounded-3 mb-3">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="alert alert-danger py-2 px-3 small fw-medium rounded-3 mb-3">
                    {{ $errors->first() }}
                </div>
            @endif

            <!-- FORM PEMILIH (LOGIN VIA NIK) -->
            <div id="panel-pemilih" class="{{ $initialTab === 'pemilih' ? '' : 'd-none' }}">
                <div class="mb-3">
                    <h2 class="h5 fw-bold text-dark mb-1">Masuk Pemilih</h2>
                    <p class="text-secondary small mb-0">
                        Masukkan 16 digit NIK yang terdaftar pada DPT periode aktif untuk menuju bilik suara.
                    </p>
                </div>

                <form action="{{ route('login.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="login_mode" value="pemilih">

                    <div class="mb-4">
                        <label for="nik-input" class="form-label small fw-semibold text-dark">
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
                            class="form-control form-control-lg rounded-3 fs-6"
                        >
                        <div class="form-text small">
                            Login pemilih tidak memerlukan password, cukup NIK terdaftar.
                        </div>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-sk-primary btn-lg rounded-3 fs-6">
                            Masuk dengan NIK
                        </button>
                    </div>
                </form>
            </div>

            <!-- FORM ADMIN (LOGIN VIA EMAIL & PASSWORD) -->
            <div id="panel-admin" class="{{ $initialTab === 'admin' ? '' : 'd-none' }}">
                <div class="mb-3">
                    <h2 class="h5 fw-bold text-dark mb-1">Masuk Panitia / Admin</h2>
                    <p class="text-secondary small mb-0">
                        Gunakan email dan password akun panitia untuk mengelola pemilihan.
                    </p>
                </div>

                <form action="{{ route('login.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="login_mode" value="admin">

                    <div class="mb-3">
                        <label for="email-input" class="form-label small fw-semibold text-dark">
                            Email Admin
                        </label>
                        <input
                            id="email-input"
                            type="email"
                            name="login"
                            value="{{ $initialTab === 'admin' ? old('login') : '' }}"
                            placeholder="Masukkan email admin"
                            required
                            class="form-control form-control-lg rounded-3 fs-6"
                        >
                    </div>

                    <div class="mb-4">
                        <label for="password-input" class="form-label small fw-semibold text-dark">
                            Password
                        </label>
                        <input
                            id="password-input"
                            type="password"
                            name="password"
                            placeholder="Masukkan password"
                            required
                            class="form-control form-control-lg rounded-3 fs-6"
                        >
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-sk-primary btn-lg rounded-3 fs-6">
                            Masuk sebagai Admin
                        </button>
                        <a href="{{ route('admin.register') }}" class="btn btn-sk-outline btn-lg rounded-3 fs-6">
                            Buat Akun Admin
                        </a>
                    </div>
                </form>
            </div>

            <div class="mt-4 pt-3 border-top text-center text-muted" style="font-size: 0.75rem;">
                &copy; 2026 SuaraKita. Semua Hak Dilindungi.
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const tabButtons = Array.from(document.querySelectorAll('.sk-tab-btn'));
            const panelPemilih = document.getElementById('panel-pemilih');
            const panelAdmin = document.getElementById('panel-admin');
            const nikInput = document.getElementById('nik-input');
            let currentTab = '{{ $initialTab }}';

            function setActiveTab(tab) {
                currentTab = tab;

                tabButtons.forEach((btn) => {
                    const isActive = btn.dataset.tab === tab;
                    btn.setAttribute('aria-selected', String(isActive));
                    btn.classList.toggle('active', isActive);
                });

                panelPemilih.classList.toggle('d-none', tab !== 'pemilih');
                panelAdmin.classList.toggle('d-none', tab !== 'admin');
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
