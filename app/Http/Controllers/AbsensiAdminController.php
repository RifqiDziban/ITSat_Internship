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
        // Mencari Absensi berdasarkan ID
        $absensi = Absensi::findOrFail($id);

        // Langsung update semua data yang ada dalam form tanpa pengecekan kondisi
        $absensi->update([
            'tanggal' => $request->tanggal,
            'jam_masuk' => $request->jam_masuk,
            'jam_keluar' => $request->jam_keluar,
            'keterangan' => $request->keterangan,
        ]);

        // Redirect setelah update
        return redirect()->route('absensi-admin', ['userId' => $absensi->user_id])
            ->with('success', 'Absensi berhasil diperbarui');
    }


    public function destroy($id, $userId)
    {
        $absensi = Absensi::findOrFail($id);
        $absensi->delete();

        return redirect()->route('absensi-admin', ['userId' => $userId])->with('success', 'Absensi berhasil dihapus');
    }

    public function dataAbsen()
    {
        $users = User::has('absensis')->with('profile')->get();
        return view('layouts.admin.data-absen-admin', compact('users'));
    }

    public function show($id)
    {
        $absensis = Absensi::where('user_id', $id)->get();

        return view('absensi-admin', compact('absensis'));
    }
}


