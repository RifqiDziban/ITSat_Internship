<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.user.login');
    }

    public function submitLogin(Request $request)
    {
        $this->ensureIsNotRateLimited($request);

        $credentials = $request->validate([
            'email' => 'required|email:rfc,dns',
            'password' => 'required|string|min:6|max:100',
            'role' => 'required|in:admin,user',
        ]);

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
            $user = Auth::user();

            if ($user->role !== $credentials['role']) {
                Auth::logout();
                RateLimiter::hit($this->throttleKey($request));
                return back()->with('gagal', 'Anda tidak memiliki akses di halaman ini.');
            }

            Auth::logoutOtherDevices($credentials['password']);
            RateLimiter::clear($this->throttleKey($request));

            return $user->role === 'admin'
                ? redirect()->route('admin')
                : redirect()->route('user');
        }

        RateLimiter::hit($this->throttleKey($request));
        return back()->with('gagal', 'Email atau password salah')->withInput();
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
        // Pengecekan role dilakukan sebelum logout
        $role = Auth::user()->role ?? 'user'; // Default 'user' jika Auth::user() null

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Redirect berdasarkan role user
        return redirect()->route($role === 'admin' ? 'login-admin' : 'login')
                         ->with('status', 'Berhasil logout');
    }
}
