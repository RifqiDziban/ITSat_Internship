<?php

namespace App\Http\Controllers;

use App\Models\Perencanaan;
use Illuminate\Http\Request;

class AdminPerencanaanController extends Controller
{
    public function index()
    {
        $perencanaans = Perencanaan::all();
        return view('layouts.admin.daftar-perencanaan', compact('perencanaans'));
    }

    public function edit($id)
    {
        $perencanaan = Perencanaan::findOrFail($id);
        return view('layouts.admin.edit-perencanaan', compact('perencanaan'));
    }

    public function update(Request $request, $id)
    {
        $perencanaan = Perencanaan::findOrFail($id);

        // Menghapus format "Rp" dan titik
        $fee = preg_replace('/[^0-9]/', '', $request->fee); // Hanya angka yang dipertahankan

        $perencanaan->update([
            'fee' => $fee
        ]);

        return response()->json(['message' => 'Perencanaan berhasil diperbarui.']);
    }

    public function destroy($id)
    {
        $perencanaan = Perencanaan::findOrFail($id);
        $perencanaan->delete();

        return response()->json(['message' => 'Data perencanaan berhasil dihapus.']);
    }
}
