
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | SuaraKita</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen bg-cover bg-center bg-no-repeat"
      style="background-image: linear-gradient(90deg, rgba(100,0,0,.65), rgba(120,0,0,.15)), url('{{ asset("images/login-bg.png") }}');">

    <main class="min-h-screen flex items-center justify-end p-6 md:p-12">

        <section class="w-full max-w-md bg-white/95 backdrop-blur-sm rounded-2xl shadow-2xl p-8 md:p-10">

            <div class="text-center mb-8">
                <h1 class="text-4xl font-extrabold text-red-700">
                    Suara<span class="text-gray-900">Kita</span>
                </h1>

                <p class="text-gray-500 text-sm mt-2">
                    Sistem Pemilihan Kepala Desa
                </p>

                <div class="w-16 h-1 bg-red-600 mx-auto mt-5 rounded-full"></div>
            </div>

            <div class="mb-7">
                <h2 class="text-2xl font-bold text-gray-800">
                    Selamat Datang!
                </h2>

                <p class="text-gray-500 text-sm mt-2">
                    Silakan masuk untuk menggunakan hak suara Anda.
                </p>
            </div>

            <form action="{{ route('login.store') }}" method="POST">
                @csrf

                <div class="mb-5">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        NIK / Email
                    </label>

                    <input
                        type="text"
                        name="login"
                        placeholder="Masukkan NIK atau email"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                    >
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        placeholder="Masukkan password"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                    >
                </div>

                <button
                    type="submit"
                    class="w-full bg-red-700 hover:bg-red-800 text-white font-bold py-3 rounded-lg transition duration-200 shadow-md"
                >
                    Masuk
                </button>
                <a
                    href="{{ route('admin.register') }}"
                    class="block w-full text-center border border-red-700 text-red-700 hover:bg-red-50 font-bold py-3 rounded-lg transition duration-200 mt-3"
                >
                    Buat Akun Admin
                </a>
            </form>

            <div class="mt-8 text-center text-xs text-gray-400">
                &copy; 2026 SuaraKita. Semua Hak Dilindungi.
            </div>

        </section>

    </main>

</body>
</html>