<?php

// app/Http/Controllers/UserPerencanaanController.php

namespace App\Http\Controllers;

use App\Models\Perencanaan;
use Illuminate\Http\Request;

class UserPerencanaanController extends Controller
{
    public function index()
    {
        $perencanaans = Perencanaan::where('user_id', auth()->id())->get();

        return view('layouts.user.perencanaan-user', compact('perencanaans'));
    }

    public function create()
    {
        return view('layouts.user.lengkapi-perencanaan');
    }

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

        return redirect()->route('perencanaan-user');
    }
}
