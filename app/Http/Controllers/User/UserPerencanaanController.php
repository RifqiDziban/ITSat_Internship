<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Perencanaan;
use App\Http\Requests\User\StoreUserPerencanaanRequest;
use App\Http\Requests\User\UpdateUserPerencanaanRequest;


class UserPerencanaanController extends Controller
{
    public function index()
    {
        $perencanaans = Perencanaan::where('user_id', auth()->id())->get();
        return view('layouts.user.user-perencanaan', compact('perencanaans'));
    }

    public function lengkapi()
    {
        $perencanaan = Perencanaan::where('user_id', auth()->id())->first();
        return view('layouts.user.user-lengkapi-perencanaan', compact('perencanaan'));
    }

    public function store(StoreUserPerencanaanRequest $request)
    {
        Perencanaan::create([
            'user_id' => auth()->id(),
            'jobdesk' => implode(', ', $request->jobdesk),
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_akhir' => $request->tanggal_akhir,
        ]);

        return redirect()->route('user-perencanaan')->with('success', 'Perencanaan berhasil disimpan.');
    }


    public function update(UpdateUserPerencanaanRequest $request, $id)
    {
        $perencanaan = Perencanaan::where('user_id', auth()->id())->findOrFail($id);

        $perencanaan->update([
            'jobdesk' => implode(', ', $request->jobdesk),
            'tanggal_mulai' => $request->tanggal_mulai,
            'tanggal_akhir' => $request->tanggal_akhir,
        ]);

        return redirect()->route('user-perencanaan')->with('success', 'Perencanaan berhasil diperbarui.');
    }

}
