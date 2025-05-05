<?php

namespace App\Http\Controllers;

use App\Models\Jurnal;
use Illuminate\Http\Request;
use Carbon\Carbon;

class JurnalAdminController extends Controller
{
    public function index()
    {
        // Menampilkan daftar user yang telah mengisi jurnal
        $users = \App\Models\User::has('jurnals')->get();
        return view('layouts.admin.data-jurnal-admin', compact('users'));
    }
    public function show($id)
    {
        // Menampilkan detail jurnal untuk user tertentu dengan relasi yang benar
        $user = \App\Models\User::with('jurnals.komentar')->findOrFail($id);

        // Memastikan tanggal diubah ke format yang benar menggunakan Carbon
        foreach ($user->jurnals as $jurnal) {
            $jurnal->tanggal_mulai = Carbon::parse($jurnal->tanggal_mulai)->format('d-M-Y');
            $jurnal->tanggal_akhir = Carbon::parse($jurnal->tanggal_akhir)->format('d-M-Y');
        }

        return view('layouts.admin.detail-jurnal-admin', compact('user'));
    }


    public function storeKomentar(Request $request, $id)
    {
        // Menambahkan komentar untuk jurnal tertentu
        $jurnal = Jurnal::find($id);

        // Pastikan Anda menggunakan relasi yang benar: 'komentar' (singular)
        $jurnal->komentar()->create([ // perbaiki 'komentars' menjadi 'komentar'
            'komentar' => $request->komentar,
        ]);

        return redirect()->route('admin.jurnal-detail', $jurnal->user_id);
    }

}
