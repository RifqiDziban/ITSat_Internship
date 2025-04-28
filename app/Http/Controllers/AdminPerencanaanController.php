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
        $fee = preg_replace('/[^0-9]/', '', $request->fee);

        if (empty($fee)) {
            $fee = null;
        }

        if ($fee > 1000000000) {
            return redirect()->back()->withErrors(['fee' => 'Fee melebihi batas maksimum Rp 1 Miliar'])->withInput();
        }

        $perencanaan->update([
            'jobdesk' => $request->jobdesc,
            'tanggal_mulai' => $request->start_date,
            'tanggal_akhir' => $request->end_date,
            'fee' => $fee,
        ]);

        return redirect()->route('daftar-perencanaan');
    }

    public function destroy($id)
    {
        Perencanaan::destroy($id);
        return redirect()->route('daftar-perencanaan');
    }
}
