<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsensiUserController extends Controller
{
    public function index()
    {
        $absensis = Absensi::where('user_id', Auth::id())
            ->orderBy('tanggal', 'desc')
            ->get();

        return view('layouts.user.absensi-user', compact('absensis'));
    }

    public function create()
    {
        return view('layouts.user.add-absensi-user');
    }

    public function store(Request $request)
{
    $request->validate([
        'tanggal' => 'required|date',
        'keterangan' => 'required|in:Hadir,Sakit,Izin',
        'jam_masuk' => 'required_if:keterangan,Hadir|nullable|date_format:H:i',
        'jam_keluar' => 'required_if:keterangan,Hadir|nullable|date_format:H:i|after:jam_masuk',
        'catatan' => 'required_if:keterangan,Sakit,Izin|nullable|string|max:2000'
    ]);

    $data = [
        'user_id' => Auth::id(),
        'tanggal' => $request->tanggal,
        'keterangan' => $request->keterangan,
        'catatan' => $request->keterangan !== 'Hadir' ? $request->catatan : null,
    ];

    if ($request->keterangan === 'Hadir') {
        $data['jam_masuk'] = $request->jam_masuk;
        $data['jam_keluar'] = $request->jam_keluar;
    }

    Absensi::create($data);

    return redirect()->route('absensi-user')->with('success', 'Absensi berhasil ditambahkan');
}
}
