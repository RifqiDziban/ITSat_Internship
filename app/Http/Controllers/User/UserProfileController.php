<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Profile;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use App\Http\Requests\User\UpdateUserProfileRequest;


class UserProfileController extends Controller
{
    public function update()
    {
        $profile = Auth::user()->profile ?? new Profile();
        return view('layouts.user.user-profile', compact('profile'));
    }

    public function store(UpdateUserProfileRequest $request)
    {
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
                    'lama_magang' => $request->lama_magang,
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

            if ($request->hasFile('ktp')) {
                if ($profile->ktp_path) {
                    Storage::disk('public')->delete($profile->ktp_path);
                }

                $file = $request->file('ktp');
                $extension = strtolower($file->getClientOriginalExtension());

                // Validasi ekstensi file
                if (!in_array($extension, ['jpg', 'jpeg', 'png', 'pdf'])) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Format file tidak didukung. Gunakan format JPG, JPEG, PNG, atau PDF.'
                    ], 422);
                }

                $fileName = 'ktp_' . Auth::id() . '_' . time() . '.' . $extension;
                $path = $file->storeAs('ktp', $fileName, 'public');
                $profile->ktp_path = $path;
            }

            $profile->save();
            DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Profil berhasil diperbarui'
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbarui profil: ' . $e->getMessage()
            ], 500);
        }
    }
}
