<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    public function update()
    {
        $profile = Auth::user()->profile ?? new Profile();
        return view('layouts.user.user-profile', compact('profile'));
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
            'asal_kampus' => 'required',
            'jurusan' => 'nullable|string|max:100',
            'semester' => 'nullable|string|max:20',
            'ktp' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        DB::beginTransaction();

        try {
            $profile = Auth::user()->profile()->updateOrCreate(
                ['user_id' => Auth::id()],
                [
                    'no_handphone' => $request->no_handphone,
                    'tempat_lahir' => $request->tempat_lahir,
                    'tanggal_lahir' => $request->tanggal_lahir,
                    'alamat' => $request->alamat,
                    'gender' => $request->gender,
                    'asal_kampus' => $request->asal_kampus,
                    'jurusan' => $request->jurusan,
                    'semester' => $request->semester,
                ]
            );

            if ($request->password) {
                $user = Auth::user();
                $user->password = Hash::make($request->password);
                $user->save();
            }

            // Handle photo profile upload
            if ($request->hasFile('photo_profile')) {
                // Delete old photo if exists
                if ($profile->photo_profile) {
                    Storage::disk('public')->delete($profile->photo_profile);
                }

                $path = $request->file('photo_profile')->store('profiles', 'public');
                $profile->photo_profile = $path;
            }

            // Handle KTP upload
            if ($request->hasFile('ktp')) {
                // Delete old KTP if exists
                if ($profile->ktp_path) {
                    Storage::disk('public')->delete($profile->ktp_path);
                }

                $file = $request->file('ktp');
                $originalName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
                $extension = $file->getClientOriginalExtension();

                // Buat nama file yang unik
                $fileName = 'ktp_' . Auth::id() . '_' . time() . '.' . $extension;

                // Simpan file ke folder ktp
                $path = $file->storeAs('ktp', $fileName, 'public');
                $profile->ktp_path = $path;
            }

            $profile->save();
            DB::commit();

            return redirect()->route('user-profile')->with('success', 'Profil berhasil diperbarui');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Gagal memperbarui profil: ' . $e->getMessage());
        }
    }
}
