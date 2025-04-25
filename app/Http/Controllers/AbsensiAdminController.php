<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\User;
use Illuminate\Http\Request;


class AbsensiAdminController extends Controller
{
    public function index($userId = null)
    {
        if ($userId) {
            $absensis = Absensi::where('user_id', $userId)->get();
        } else {
            $absensis = Absensi::all();
        }

        return view('layouts.admin.absensi-admin', compact('absensis'));
    }


    public function edit($id)
    {
        $absensi = Absensi::findOrFail($id);
        return view('layouts.admin.edit-absensi-admin', compact('absensi'));
    }

    public function update(Request $request, $id)
    {
        $absensi = Absensi::findOrFail($id);

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'jam_masuk' => 'required|date_format:H:i',
            'jam_keluar' => 'required|date_format:H:i',
            'keterangan' => 'required|in:Hadir,Sakit,Izin',
        ]);

        // Update hanya kolom yang dikirimkan (yang diubah)
        if ($request->has('tanggal') && !empty($validated['tanggal'])) {
            $absensi->tanggal = $validated['tanggal'];
        }

        if ($request->has('jam_masuk') && !empty($validated['jam_masuk'])) {
            $absensi->jam_masuk = $validated['jam_masuk'];
        }

        if ($request->has('jam_keluar') && !empty($validated['jam_keluar'])) {
            $absensi->jam_keluar = $validated['jam_keluar'];
        }

        if ($request->has('keterangan') && !empty($validated['keterangan'])) {
            $absensi->keterangan = $validated['keterangan'];
        }

        $absensi->save();

        return redirect()->route('absensi-admin', ['userId' => $absensi->user_id])->with('success', 'Absensi berhasil diperbarui');
    }


    public function destroy($id, $userId)
    {
        $absensi = Absensi::findOrFail($id);
        $absensi->delete();

        return response()->json([
            'message' => 'Data absensi berhasil dihapus.'
        ]);
    }

    public function dataAbsen()
    {
        // Ambil semua user yang memiliki absensi
        $users = User::has('absensis')->with('profile')->get();
        return view('layouts.admin.data-absen-admin', compact('users'));
    }

    public function show($id)
    {
        $absensis = Absensi::where('user_id', $id)->get();

        return view('absensi-admin', compact('absensis'));
    }
}
