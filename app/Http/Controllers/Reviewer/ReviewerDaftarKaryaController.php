<?php

namespace App\Http\Controllers\Reviewer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Karya;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class ReviewerDaftarKaryaController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'user')->with('karyas')->get();
        return view('layouts.reviewer.v-daftar-karya-magang', compact('users'));
    }

    public function show(User $user)
    {
        $karyas = $user->karyas;
        return view('layouts.reviewer.v-view-karya-magang', compact('user', 'karyas'));
    }

    public function download(Karya $karya)
    {
        return Storage::disk('public')->download($karya->file_path, $karya->file_name);
    }
}
