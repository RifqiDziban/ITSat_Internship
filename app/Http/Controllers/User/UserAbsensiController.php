<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Perencanaan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class UserAbsensiController extends Controller
{
    public function index()
    {
        $perencanaan = Perencanaan::where('user_id', auth()->id())->first();

        if (!$perencanaan) {
            return view('layouts.user.user-absensi', [
                'message' => 'Lengkapi perencanaan terlebih dahulu untuk mengakses menu ini',
                'absensis' => collect() // Empty collection
            ]);
        }

        $absensis = Absensi::where('user_id', auth()->id())
            ->where('perencanaan_id', $perencanaan->id)
            ->orderBy('tanggal', 'asc')
            ->get();

        return view('layouts.user.user-absensi', compact('absensis', 'perencanaan'));
    }

    public function add()
    {
        $perencanaan = Perencanaan::where('user_id', Auth::id())->first();

        if (!$perencanaan) {
            return redirect()->route('user-absensi')
                ->with('error', 'Lengkapi perencanaan terlebih dahulu');
        }

        return view('layouts.user.user-add-absensi', [
            'perencanaan_id' => $perencanaan->id
        ]);
    }

    public function store(Request $request)
    {
        try {
            $perencanaan = Perencanaan::where('user_id', Auth::id())->first();

            if (!$perencanaan) {
                return redirect()->route('user-absensi')
                    ->with('error', 'Lengkapi perencanaan terlebih dahulu');
            }

            $validated = $request->validate([
                'perencanaan_id' => 'required|exists:perencanaans,id',
                'tanggal' => 'required|date',
                'keterangan' => 'required|in:Hadir,Sakit,Izin',
                'jam_masuk' => 'required_if:keterangan,Hadir|nullable|date_format:H:i',
                'jam_keluar' => [
                    'required_if:keterangan,Hadir',
                    'nullable',
                    'date_format:H:i',
                    function ($attribute, $value, $fail) use ($request) {
                        if ($request->keterangan === 'Hadir' && $value && $request->jam_masuk && $value <= $request->jam_masuk) {
                            $fail('Jam keluar harus setelah jam masuk');
                        }
                    }
                ],
                'catatan' => 'required_if:keterangan,Sakit,Izin|nullable|string|max:2000'
            ]);

            $data = [
                'user_id' => Auth::id(),
                'perencanaan_id' => $validated['perencanaan_id'],
                'tanggal' => $validated['tanggal'],
                'keterangan' => $validated['keterangan'],
                'catatan' => $validated['keterangan'] !== 'Hadir' ? $validated['catatan'] : null,
            ];

            if ($validated['keterangan'] === 'Hadir') {
                $data['jam_masuk'] = $validated['jam_masuk'];
                $data['jam_keluar'] = $validated['jam_keluar'];
            }

            Absensi::create($data);

            return redirect()->route('user-absensi')
                ->with('success', 'Absensi berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }
}
