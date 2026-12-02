<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Admin - SuaraKita</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100 flex items-center justify-center p-4">

    <div class="bg-white w-full max-w-md p-8 rounded-xl shadow-lg">
        <h1 class="text-2xl font-bold text-red-700 mb-6 text-center">
            Buat Akun Admin
        </h1>

        <form action="{{ route('admin.register.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block mb-2 font-semibold">Nama</label>
                <input type="text" name="name" value="{{ old('name') }}"
                    class="w-full border rounded-lg p-3" required>
                @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-semibold">Email</label>
                <input type="email" name="email" value="{{ old('email') }}"
                    class="w-full border rounded-lg p-3" required>
                @error('email')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-4">
                <label class="block mb-2 font-semibold">Password</label>
                <input type="password" name="password"
                    class="w-full border rounded-lg p-3" required>
                @error('password')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label class="block mb-2 font-semibold">Konfirmasi Password</label>
                <input type="password" name="password_confirmation"
                    class="w-full border rounded-lg p-3" required>
            </div>

            <button type="submit"
                class="w-full bg-red-700 hover:bg-red-800 text-white font-bold py-3 rounded-lg">
                Daftar Admin
            </button>
        </form>

        <a href="{{ route('login') }}"
            class="block text-center text-red-700 mt-5">
            Kembali ke Login
        </a>
    </div>

</body>
</html>