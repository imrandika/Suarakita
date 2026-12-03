<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pemilih;
use App\Models\PeriodePemilihan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UnifiedAuthController extends Controller
{
    public function showLoginForm(): View|RedirectResponse
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('admin.dashboard');
        }

        if (Auth::guard('pemilih')->check()) {
            /** @var Pemilih $pemilih */
            $pemilih = Auth::guard('pemilih')->user();

            return redirect()->route($pemilih->sudahMemilih() ? 'voting.selesai' : 'voting.index');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['nullable', 'string'],
        ]);

        $throttleKey = Str::transliterate(Str::lower($request->input('login')).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'login' => "Terlalu banyak percobaan login. Coba lagi dalam {$seconds} detik.",
            ]);
        }

        $loginInput = trim($request->input('login'));
        $password = (string) $request->input('password', '');

        // Jika input berupa format email -> autentikasi sebagai Admin (guard: web)
        if (filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
            if ($password !== '' && Auth::guard('web')->attempt(['email' => $loginInput, 'password' => $password], $request->boolean('remember'))) {
                RateLimiter::clear($throttleKey);
                $request->session()->regenerate();

                return redirect()->route('admin.dashboard');
            }
        } else {
            // Login Pemilih memakai NIK (16 digit) sesuai tabel pemilih manual
            $periode = PeriodePemilihan::getAktif();

            if (! $periode) {
                throw ValidationException::withMessages([
                    'login' => 'Saat ini tidak ada periode pemilihan yang aktif.',
                ]);
            }

            $pemilih = Pemilih::where('id_periode', $periode->id_periode)
                ->where('nik', $loginInput)
                ->first();

            if ($pemilih) {
                RateLimiter::clear($throttleKey);
                Auth::guard('pemilih')->login($pemilih);
                $request->session()->regenerate();

                return redirect()->route($pemilih->sudahMemilih() ? 'voting.selesai' : 'voting.index');
            }
        }

        RateLimiter::hit($throttleKey, 60);

        throw ValidationException::withMessages([
            'login' => 'NIK tidak terdaftar pada DPT periode aktif atau kredensial Admin salah.',
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();
        Auth::guard('pemilih')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
