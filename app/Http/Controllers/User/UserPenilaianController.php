<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Penilaian;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;

class UserPenilaianController extends Controller
{
    public function nilai()
    {
        $penilaian = Penilaian::with('perencanaan')
            ->where('user_id', Auth::id())
            ->latest()
            ->first();

        return view('layouts.user.user-nilai', compact('penilaian'));
    }

    public function sertifikat()
    {
        $penilaian = Penilaian::with('perencanaan')
            ->where('user_id', Auth::id())
            ->latest()
            ->first();

        return view('layouts.user.user-sertifikat', compact('penilaian'));
    }

    public function downloadNilai($id)
    {
        $penilaian = Penilaian::where('user_id', Auth::id())->findOrFail($id);

        if (empty($penilaian->pdf_path)) {
            abort(404, 'File penilaian belum tersedia');
        }

        // Bangun path lengkap
        $filePath = 'public/' . $penilaian->pdf_path;

        // Verifikasi file ada
        if (!Storage::exists($filePath)) {
            \Log::error('File not found: ' . $filePath);
            abort(404, 'File penilaian tidak ditemukan');
        }

        // Nama file untuk download
        $downloadName = 'Penilaian_Magang_' . $penilaian->user->name . '.pdf';

        // Download file
        return Storage::download($filePath, $downloadName);
    }

    public function downloadSertifikat($id)
    {
        $penilaian = Penilaian::where('user_id', Auth::id())->findOrFail($id);

        // Validasi path sertifikat
        if (empty($penilaian->sertifikat_path)) {
            abort(404, 'Sertifikat belum tersedia');
        }

        // Normalisasi path
        $filePath = $penilaian->sertifikat_path;

        // Hilangkan awalan 'public/' jika ada
        $filePath = str_replace('public/', '', $filePath);

        // Cek di storage public
        if (!Storage::disk('public')->exists($filePath)) {
            \Log::error('Sertifikat not found at path: ' . $filePath);
            abort(404, 'File sertifikat tidak ditemukan');
        }

        // Generate nama download
        $extension = pathinfo($filePath, PATHINFO_EXTENSION);
        $downloadName = 'Sertifikat_Magang_' . $penilaian->user->name . '.' . $extension;

        return Storage::disk('public')->download($filePath, $downloadName);
    }
}
