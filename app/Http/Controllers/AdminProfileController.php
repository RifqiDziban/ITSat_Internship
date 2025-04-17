<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminProfileController extends Controller
{
    public function update()
    {
        // Ambil data profil user yang sedang login, atau buat profil baru jika belum ada
        $profile = Auth::user()->profile ?? new Profile();
        return view('layouts.admin.profile-admin', compact('profile'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap' => 'required',
            'no_handphone' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required',
            'gender' => 'required',
            'password' => 'nullable|min:6',
            'photo_profile' => 'nullable|image',
        ]);

        $profile = Auth::user()->profile()->updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'nama_lengkap' => $request->nama_lengkap,
                'no_handphone' => $request->no_handphone,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat' => $request->alamat,
                'gender' => $request->gender,
                'asal_kampus' => null,  // Admin tidak memiliki field asal_kampus
            ]
        );

        // Update password jika ada perubahan
        if ($request->password) {
            $user = Auth::user();
            $user->password = Hash::make($request->password);
            $user->save();
        }

        // Mengupload foto profil jika ada
        if ($request->hasFile('photo_profile')) {
            $path = $request->file('photo_profile')->store('profiles', 'public');
            $profile->photo_profile = $path;
        }

        $profile->save();

        return redirect()->route('profile-admin')->with('success', 'Profile updated successfully');
    }
}
