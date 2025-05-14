<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Perencanaan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiUserController extends Controller
{
public function index()
{
    $perencanaan = Perencanaan::where('user_id', auth()->id())->first();

    if (!$perencanaan) {
        return view('layouts.user.absensi-user', [
            'message' => 'Lengkapi perencanaan terlebih dahulu untuk mengakses menu ini',
            'absensis' => collect() // Empty collection
        ]);
    }

    $absensis = Absensi::where('user_id', auth()->id())
                      ->where('perencanaan_id', $perencanaan->id)
                      ->orderBy('tanggal', 'desc')
                      ->get();

    return view('layouts.user.absensi-user', compact('absensis', 'perencanaan'));
}

    public function create()
    {
        $perencanaan = Perencanaan::where('user_id', Auth::id())->first();

        if (!$perencanaan) {
            return redirect()->route('absensi-user')
                           ->with('error', 'Lengkapi perencanaan terlebih dahulu');
        }

        return view('layouts.user.add-absensi-user', [
            'perencanaan_id' => $perencanaan->id
        ]);
    }

    public function store(Request $request)
    {
        try {
            $perencanaan = Perencanaan::where('user_id', Auth::id())->first();

            if (!$perencanaan) {
                return redirect()->route('absensi-user')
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

            return redirect()->route('absensi-user')
                        ->with('success', 'Absensi berhasil ditambahkan');

        } catch (\Exception $e) {
            return redirect()->back()
                        ->with('error', 'Terjadi kesalahan: '.$e->getMessage())
                        ->withInput();
        }
    }
}
