<?php

namespace App\Http\Controllers\Reviewer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Perencanaan;
use App\Models\Absensi;
use App\Models\Jurnal;
use Illuminate\Support\Facades\Log;

class ReviewerDashboardController extends Controller
{
    public function index()
    {
        // Hitung statistik (opsional)
        $totalPerencanaan = Perencanaan::count();
        $totalAbsensi = Absensi::count();
        $totalJurnal = Jurnal::count();

        // Ambil data recent activities (perencanaan dengan relasi user dan profile)
        $recentActivities = Perencanaan::with(['user', 'user.profile'])
            ->latest()
            ->paginate(10)
            ->through(function ($item) {
                return (object) [
                    'user_id' => $item->user->id,
                    'user_name' => $item->user->name,
                    'user_email' => $item->user->email,
                    'photo_profile' => $item->user->profile->photo_profile ?? null,
                    'title' => $item->jobdesk,
                    'description' => $item->deskripsi,
                    'tanggal_mulai' => $item->tanggal_mulai,
                    'tanggal_akhir' => $item->tanggal_akhir
                ];
            });

        return view('layouts.reviewer.v-dashboard', compact(
            'totalPerencanaan',
            'totalAbsensi',
            'totalJurnal',
            'recentActivities'
        ));
    }

 public function showProfile($userId)
    {
        try {
            $user = User::with(['profile'])->findOrFail($userId);

            $profileData = [
                'asal_kampus' => $user->profile->asal_kampus ?? 'Belum diisi',
                'jurusan' => $user->profile->jurusan ?? 'Belum diisi',
                'semester' => $user->profile->semester ?? 'Belum diisi',
                'no_handphone' => $user->profile->no_handphone ?? 'Belum diisi',
                'tempat_lahir' => $user->profile->tempat_lahir ?? 'Belum diisi',
                'tanggal_lahir' => $user->profile->tanggal_lahir
                    ? \Carbon\Carbon::parse($user->profile->tanggal_lahir)->format('d-m-Y')
                    : 'Belum diisi',
                'alamat' => $user->profile->alamat ?? 'Belum diisi',
                'gender' => $user->profile->gender ?? 'Belum diisi',
                'ktp_path' => $user->profile->ktp_path
                    ? asset('storage/' . $user->profile->ktp_path)
                    : null,
                'photo_profile' => $user->profile->photo_profile
                    ? asset('storage/' . $user->profile->photo_profile)
                    : asset('images/default-profile.png') // Gunakan asset lokal
            ];

            return response()->json([
                'success' => true,
                'data' => [
                    'user' => [
                        'id' => $user->id,
                        'name' => $user->name,
                        'email' => $user->email,
                        'photo_profile' => $profileData['photo_profile']
                    ],
                    'profile' => $profileData
                ]
            ]);

        } catch (\Exception $e) {
            \Log::error("Error fetching profile: " . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan sistem'
            ], 500);
        }
    }
}
