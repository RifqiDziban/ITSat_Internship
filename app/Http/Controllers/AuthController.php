<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{

    function showLogin()
    {
        return view('auth.login');
    }

    public function submitLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'role' => 'required|in:admin,user', // Validasi role yang dikirim dari form
        ]);

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
            $user = Auth::user();

            if ($user->role !== $credentials['role']) {
                Auth::logout();
                return back()->with('gagal', 'Anda tidak memiliki akses di halaman ini.');
            }

            // Redirect sesuai role
            return $user->role === 'admin'
                ? redirect()->route('admin')
                : redirect()->route('user');
        }

        return back()->with('gagal', 'Email atau password salah')->withInput();
    }
}
