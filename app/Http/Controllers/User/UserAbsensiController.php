<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Perencanaan;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\User\StoreUserAbsensiRequest;
use Carbon\Carbon;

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

        // Cek apakah sudah ada absen hari ini
        $today = Carbon::today()->toDateString();
        $existingAbsensi = Absensi::where('user_id', Auth::id())
            ->where('perencanaan_id', $perencanaan->id)
            ->whereDate('tanggal', $today)
            ->first();

        if ($existingAbsensi) {
            return redirect()->route('user-absensi')
                ->with('error', 'Anda sudah melakukan absen hari ini');
        }

        return view('layouts.user.user-add-absensi', [
            'perencanaan_id' => $perencanaan->id
        ]);
    }

    public function store(StoreUserAbsensiRequest $request)
    {
        try {
            $perencanaan = Perencanaan::where('user_id', Auth::id())->first();

            if (!$perencanaan) {
                return redirect()->route('user-absensi')
                    ->with('error', 'Lengkapi perencanaan terlebih dahulu');
            }

            // Validasi absensi ganda
            $existingAbsensi = Absensi::where('user_id', Auth::id())
                ->where('perencanaan_id', $perencanaan->id)
                ->whereDate('tanggal', $request->tanggal)
                ->first();

            if ($existingAbsensi) {
                return redirect()->back()
                    ->with('error', 'Anda sudah melakukan absen pada tanggal ini')
                    ->withInput();
            }

            $validated = $request->validated();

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
