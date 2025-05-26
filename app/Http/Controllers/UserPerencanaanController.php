<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Perencanaan;

class UserPerencanaanController extends Controller
{
    public function index()
    {
        $perencanaans = Perencanaan::where('user_id', auth()->id())->get();
        return view('layouts.user.perencanaan-user', compact('perencanaans'));
    }

    public function lengkapi()
    {
        $perencanaan = Perencanaan::where('user_id', auth()->id())->first();
        return view('layouts.user.lengkapi-perencanaan', compact('perencanaan'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jobdesk' => 'required|array|min:1|max:5',
            'jobdesk.*' => 'required|string|in:IT Support,IT Operation,Full Stack Developer,Web Developer,Mobile Developer,Data Science,Data Analyst,System Analyst,UI/UX',
            'tanggal_mulai' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        Perencanaan::create([
            'user_id' => auth()->id(),
            'jobdesk' => implode(', ', $validated['jobdesk']),
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_akhir' => $validated['tanggal_akhir'],
        ]);

        return redirect()->route('perencanaan-user')->with('success', 'Perencanaan berhasil disimpan.');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'jobdesk' => 'required|array|min:1|max:5',
            'jobdesk.*' => 'required|string|in:IT Support,IT Operation,Full Stack Developer,Web Developer,Mobile Developer,Data Science,Data Analyst,System Analyst,UI/UX',
            'tanggal_mulai' => 'required|date',
            'tanggal_akhir' => 'required|date|after_or_equal:tanggal_mulai',
        ]);

        $perencanaan = Perencanaan::where('user_id', auth()->id())->findOrFail($id);
        $perencanaan->update([
            'jobdesk' => implode(', ', $validated['jobdesk']),
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_akhir' => $validated['tanggal_akhir'],
        ]);

        return redirect()->route('perencanaan-user')->with('success', 'Perencanaan berhasil diperbarui.');
    }
}
