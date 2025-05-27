<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class AdminProfileController extends Controller
{
    public function update()
    {
        // Ambil data profil user yang sedang login, atau buat profil baru jika belum ada
        $profile = Auth::user()->profile ?? new Profile();
        return view('layouts.admin.admin-profile', compact('profile'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'no_handphone' => 'required',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required',
            'gender' => 'required',
            'password' => 'nullable|min:6',
            'photo_profile' => 'nullable|image|max:2048',
        ]);

        $profile = Auth::user()->profile()->updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'no_handphone' => $request->no_handphone,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat' => $request->alamat,
                'gender' => $request->gender,
                'asal_kampus' => null,  // Admin tidak memiliki field asal_kampus
                'jurusan' => null,      // Admin tidak memiliki field jurusan
                'semester' => null,      // Admin tidak memiliki field semester
                'ktp_path' => null,      // Admin tidak memiliki field KTP
            ]
        );

        if ($request->password) {
            $user = Auth::user();
            $user->password = Hash::make($request->password);
            $user->save();
        }

        // Mengupload foto profil jika ada
        if ($request->hasFile('photo_profile')) {
            // Hapus foto lama jika ada
            if ($profile->photo_profile) {
                Storage::disk('public')->delete($profile->photo_profile);
            }

            $path = $request->file('photo_profile')->store('profiles', 'public');
            $profile->photo_profile = $path;
        }

        $profile->save();

        return redirect()->route('profile-admin')->with('success', 'Profile updated successfully');
    }
}
