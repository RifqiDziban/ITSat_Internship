<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Perencanaan;
use App\Http\Requests\Admin\UpdatePerencanaanRequest;


class AdminPerencanaanController extends Controller
{
    public function index()
    {
        $perencanaans = Perencanaan::all();
        return view('layouts.admin.admin-daftar-perencanaan', compact('perencanaans'));
    }

    public function edit($id)
    {
        $perencanaan = Perencanaan::findOrFail($id);
        return view('layouts.admin.admin-edit-perencanaan', compact('perencanaan'));
    }

    public function update(UpdatePerencanaanRequest $request, $id)
    {
        $perencanaan = Perencanaan::findOrFail($id);

        // Bersihkan fee dari karakter non-numerik
        $fee = preg_replace('/[^0-9]/', '', $request->fee);

        if (empty($fee)) {
            $fee = null;
        }

        if ($fee > 1000000000) {
            return redirect()->back()->withErrors(['fee' => 'Fee melebihi batas maksimum Rp 1 Miliar'])->withInput();
        }

        $perencanaan->update([
            'jobdesk' => implode(', ', $request->jobdesk),
            'tanggal_mulai' => $request->start_date,
            'tanggal_akhir' => $request->end_date,
            'fee' => $fee,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin-daftar-perencanaan')->with('success', 'Perencanaan berhasil diperbarui');
    }


    public function destroy($id)
    {
        Perencanaan::destroy($id);
        return redirect()->route('admin-daftar-perencanaan');
    }
}
