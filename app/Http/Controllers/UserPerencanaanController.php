<?php

// app/Http/Controllers/UserPerencanaanController.php

namespace App\Http\Controllers;

use App\Models\Perencanaan;
use Illuminate\Http\Request;

class UserPerencanaanController extends Controller
{
    // Menampilkan data perencanaan yang ada
    public function index()
    {
        // Ambil data perencanaan yang dimiliki oleh user yang sedang login
        $perencanaans = Perencanaan::where('user_id', auth()->id())->get();

        // Jika belum ada data perencanaan, maka tampilkan tabel kosong
        return view('layouts.user.perencanaan-user', compact('perencanaans'));
    }

    // Menampilkan form untuk mengisi data perencanaan
    public function create()
    {
        return view('layouts.user.add-perencanaan');
    }

    // Menyimpan data perencanaan yang baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jobdesk' => 'required|string',
            'tanggal_mulai' => 'required|date',
            'tanggal_akhir' => 'required|date',
        ]);

        Perencanaan::create([
            'user_id' => auth()->id(),
            'jobdesk' => $validated['jobdesk'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_akhir' => $validated['tanggal_akhir'],
        ]);

        return response()->json(['message' => 'Perencanaan berhasil ditambahkan!']);
    }
}
