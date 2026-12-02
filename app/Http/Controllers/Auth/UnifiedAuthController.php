<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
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
            $pemilih = Auth::guard('pemilih')->user();

            return redirect()->route($pemilih->status_memilih ? 'voting.selesai' : 'voting.index');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = Str::transliterate(Str::lower($request->input('login')).'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            throw ValidationException::withMessages([
                'login' => "Terlalu banyak percobaan login. Silakan coba lagi dalam {$seconds} detik.",
            ]);
        }

        $loginInput = trim($request->input('login'));
        $password = $request->input('password');

        // Jika input berupa format email -> autentikasi sebagai Admin (guard: web)
        if (filter_var($loginInput, FILTER_VALIDATE_EMAIL)) {
            if (Auth::guard('web')->attempt(['email' => $loginInput, 'password' => $password], $request->boolean('remember'))) {
                RateLimiter::clear($throttleKey);
                $request->session()->regenerate();

                return redirect()->intended(route('admin.dashboard'));
            }
        } else {
            // Selain email -> autentikasi sebagai Pemilih menggunakan NIM (guard: pemilih)
            if (Auth::guard('pemilih')->attempt(['nim' => $loginInput, 'password' => $password])) {
                RateLimiter::clear($throttleKey);
                $request->session()->regenerate();

                $pemilih = Auth::guard('pemilih')->user();

                return redirect()->route($pemilih->status_memilih ? 'voting.selesai' : 'voting.index');
            }
        }

        RateLimiter::hit($throttleKey, 60);

        throw ValidationException::withMessages([
            'login' => 'Email/NIM atau password yang Anda masukkan salah.',
        ]);
    }

    public function logout(Request $request): RedirectResponse
    {
        if (Auth::guard('web')->check()) {
            Auth::guard('web')->logout();
        }

        if (Auth::guard('pemilih')->check()) {
            Auth::guard('pemilih')->logout();
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
