<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function submitLogin(LoginRequest $request)
    {
        $this->ensureIsNotRateLimited($request);

        // validasi sudah otomatis oleh LoginRequest
        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $token = $user->createToken('auth_token')->plainTextToken;

            // Simpan token di session
            session(['auth_token' => $token]);

            if ($user->role === 'admin') {
                return redirect()->route('admin-dashboard')->with('success', 'Login berhasil!');
            } elseif ($user->role === 'reviewer') {
                return redirect()->route('v-dashboard')->with('success', 'Login berhasil!');
            } else {
                return redirect()->route('user-dashboard')->with('success', 'Login berhasil!');
            }
        }

        RateLimiter::hit($this->throttleKey($request));

        return back()->withErrors([
            'email' => 'Email atau password salah.',
        ])->withInput();
    }

    protected function ensureIsNotRateLimited(Request $request): void
    {
        if (RateLimiter::tooManyAttempts($this->throttleKey($request), 5)) {
            throw ValidationException::withMessages([
                'email' => __('Terlalu banyak percobaan login. Silakan coba lagi dalam :seconds detik.', [
                    'seconds' => RateLimiter::availableIn($this->throttleKey($request))
                ]),
            ]);
        }
    }

    protected function throttleKey(Request $request): string
    {
        return strtolower($request->input('email')) . '|' . $request->ip();
    }

    public function logout(Request $request)
    {
        if (Auth::check()) {
            Auth::user()->tokens()->delete();
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
