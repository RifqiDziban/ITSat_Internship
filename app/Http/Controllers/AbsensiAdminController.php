<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Perencanaan;
use App\Models\User;
use Illuminate\Http\Request;

class AbsensiAdminController extends Controller
{
    public function index($userId = null)
    {
        if ($userId) {
            $absensis = Absensi::where('user_id', $userId)
                             ->with(['user', 'perencanaan'])
                             ->orderBy('tanggal', 'desc')
                             ->get();
        } else {
            $absensis = Absensi::with(['user', 'perencanaan'])
                             ->orderBy('tanggal', 'desc')
                             ->get();
        }

        return view('layouts.admin.absensi-admin', compact('absensis'));
    }

    public function edit($id)
    {
        $absensi = Absensi::with('perencanaan')->findOrFail($id);
        return view('layouts.admin.edit-absensi-admin', compact('absensi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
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

        $absensi = Absensi::findOrFail($id);

        $data = [
            'perencanaan_id' => $request->perencanaan_id,
            'tanggal' => $request->tanggal,
            'keterangan' => $request->keterangan,
            'catatan' => $request->keterangan !== 'Hadir' ? $request->catatan : null,
        ];

        if ($request->keterangan === 'Hadir') {
            $data['jam_masuk'] = $request->jam_masuk;
            $data['jam_keluar'] = $request->jam_keluar;
        } else {
            $data['jam_masuk'] = null;
            $data['jam_keluar'] = null;
        }

        $absensi->update($data);

        return redirect()->route('absensi-admin', ['userId' => $absensi->user_id])
            ->with('success', 'Absensi berhasil diperbarui');
    }

    public function destroy($id, $userId)
    {
        $absensi = Absensi::findOrFail($id);
        $absensi->delete();

        return redirect()->route('absensi-admin', ['userId' => $userId])
            ->with('success', 'Absensi berhasil dihapus');
    }

    public function dataAbsen()
    {
        $users = User::has('absensis')->with('profile')->get();
        return view('layouts.admin.data-absen-admin', compact('users'));
    }

    public function show($id)
    {
        $absensis = Absensi::where('user_id', $id)
                         ->with('perencanaan')
                         ->orderBy('tanggal', 'desc')
                         ->get();

        return view('absensi-admin', compact('absensis'));
    }
}
