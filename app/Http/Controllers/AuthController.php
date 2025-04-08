<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    function showRegistration(){
        return view('auth.register');
    }

    function submitRegistration(Request $request) {
        $user = new User();
        $user->name = $request->name;
        $user->email = $request->email;
        $user->password = bcrypt($request->password);
        $user->role = $request->role; // Menyimpan role (admin/user)
        $user->save();

        return redirect()->route('registration.submit')->with('success', 'Registrasi berhasil! Silakan login.');
    }

    function showLogin() {
        return view('auth.login');
    }

    public function submitLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();

            if ($user->role === 'admin') {
                return redirect()->route('admin'); // Redirect ke admin layout
            } else {
                return redirect()->route('user'); // Redirect ke user layout
            }
        }

        return back()->withErrors(['login' => 'Email atau password salah'])->withInput();
    }
}
