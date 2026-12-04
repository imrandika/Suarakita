<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Admin - SuaraKita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(180deg, #fffafa 0%, #fef2f2 100%);
        }
        .btn-sk-primary {
            background-color: #8F0B13;
            border-color: #8F0B13;
            color: #fff;
            font-weight: 700;
        }
        .btn-sk-primary:hover {
            background-color: #75080F;
            border-color: #75080F;
            color: #fff;
        }
        .form-control:focus {
            border-color: #8F0B13;
            box-shadow: 0 0 0 0.2rem rgba(143, 11, 19, 0.15);
        }
    </style>
</head>
<body class="min-vh-100 d-flex align-items-center justify-content-center p-3">

    <div class="card border-0 shadow-lg rounded-4 w-100" style="max-width: 450px;">
        <div class="card-body p-4 p-md-5">
            <div class="text-center mb-4">
                <h1 class="h3 fw-bolder mb-1" style="color: #8F0B13;">Buat Akun Admin</h1>
                <p class="text-secondary small mb-0">Daftarkan akun panitia pengelola SuaraKita</p>
            </div>

            <form action="{{ route('admin.register.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label fw-semibold small">Nama</label>
                    <input id="name"
                           type="text"
                           name="name"
                           value="{{ old('name') }}"
                           class="form-control form-control-lg fs-6 rounded-3 @error('name') is-invalid @enderror"
                           required>
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label fw-semibold small">Email</label>
                    <input id="email"
                           type="email"
                           name="email"
                           value="{{ old('email') }}"
                           class="form-control form-control-lg fs-6 rounded-3 @error('email') is-invalid @enderror"
                           required>
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label fw-semibold small">Password</label>
                    <input id="password"
                           type="password"
                           name="password"
                           class="form-control form-control-lg fs-6 rounded-3 @error('password') is-invalid @enderror"
                           required>
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="password_confirmation" class="form-label fw-semibold small">Konfirmasi Password</label>
                    <input id="password_confirmation"
                           type="password"
                           name="password_confirmation"
                           class="form-control form-control-lg fs-6 rounded-3"
                           required>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-sk-primary btn-lg rounded-3 fs-6">
                        Daftar Admin
                    </button>
                </div>
            </form>

            <div class="text-center mt-4">
                <a href="{{ route('login') }}" class="text-decoration-none fw-semibold small" style="color: #8F0B13;">
                    Kembali ke Login
                </a>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
