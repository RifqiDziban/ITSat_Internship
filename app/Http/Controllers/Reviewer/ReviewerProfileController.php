<?php

namespace App\Http\Controllers\Reviewer;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use App\Http\Requests\Reviewer\UpdateReviewerProfileRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ReviewerProfileController extends Controller
{
    public function update()
    {
        // Ambil data profil user yang sedang login, atau buat profil baru jika belum ada
        $profile = Auth::user()->profile ?? new Profile();
        return view('layouts.reviewer.v-profile', compact('profile'));
    }

      public function store(UpdateReviewerProfileRequest $request)
    {
        $profile = Auth::user()->profile()->updateOrCreate(
            ['user_id' => Auth::id()],
            [
                'no_handphone' => $request->no_handphone,
                'tempat_lahir' => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'alamat' => $request->alamat,
                'gender' => $request->gender,
                'asal_kampus' => null,
                'jurusan' => null,
                'semester' => null,
                'ktp_path' => null,
                'lama_magang' => null,
            ]
        );

        if ($request->password) {
            $user = Auth::user();
            $user->password = Hash::make($request->password);
            $user->save();
        }

        if ($request->hasFile('photo_profile')) {
            if ($profile->photo_profile) {
                Storage::disk('public')->delete($profile->photo_profile);
            }

            $path = $request->file('photo_profile')->store('profiles', 'public');
            $profile->photo_profile = $path;
        }

        $profile->save();

        return redirect()->route('reviewer-profile')->with('success', 'Profile updated successfully');
    }
}
