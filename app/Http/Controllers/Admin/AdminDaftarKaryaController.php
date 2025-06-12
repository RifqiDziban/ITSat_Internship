<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Karya;
use App\Models\User;
use Illuminate\Support\Facades\Storage;

class AdminDaftarKaryaController extends Controller
{
    public function index()
    {
        $users = User::where('role', 'user')->with('karyas')->get();
        return view('layouts.admin.admin-daftar-karya-magang', compact('users'));
    }

    public function show(User $user)
    {
        $karyas = $user->karyas;
        return view('layouts.admin.admin-view-karya-magang', compact('user', 'karyas'));
    }

    public function download(Karya $karya)
    {
        return Storage::disk('public')->download($karya->file_path, $karya->file_name);
    }
}
