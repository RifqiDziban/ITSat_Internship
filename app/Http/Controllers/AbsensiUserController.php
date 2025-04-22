<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiUserController extends Controller
{
    public function index()
    {
        $absensis = Absensi::where('user_id', Auth::id())->get();
        return view('layouts.user.absensi-user', compact('absensis'));
    }

    public function create()
    {
        return view('layouts.user.add-absensi-user');
    }

    public function store(Request $request)
    {
        // Validate the request
        $request->validate([
            'tanggal' => 'required|date',
            'jam_masuk' => 'required|date_format:H:i',
            'jam_keluar' => 'required|date_format:H:i',
            'keterangan' => 'required|in:Hadir,Sakit,Izin',
        ]);

        // Store the attendance
        Absensi::create([
            'user_id' => Auth::id(),
            'tanggal' => $request->tanggal,
            'jam_masuk' => $request->jam_masuk,
            'jam_keluar' => $request->jam_keluar,
            'keterangan' => $request->keterangan,
        ]);

        return redirect()->route('absensi-user')->with('success', 'Absensi berhasil ditambahkan');
    }

}

