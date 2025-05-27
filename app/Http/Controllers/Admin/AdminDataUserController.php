<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Str;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AdminDataUserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('layouts.admin.admin-daftar-user', compact('users'));
    }

    public function add()
    {
        return view('layouts.admin.admin-add-user');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|min:8',
            'role' => 'required|in:admin,user,reviewer',
        ]);

        $user = new User();
        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->password = bcrypt($validated['password']);
        $user->role = $validated['role'];
        $user->email_verified_at = Carbon::now();
        $user->remember_token = Str::random(60);
        $user->save();

        return response()->json([
            'message' => 'User berhasil ditambahkan!'
        ]);
    }

    public function edit($id)
    {
        $user = User::findOrFail($id);
        return view('layouts.admin.admin-edit-user', compact('user'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'password' => 'nullable|string|min:8',
            'role' => 'required|in:admin,user,reviewer',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        if (!empty($validated['password'])) {
            $user->password = bcrypt($validated['password']);
        }
        $user->role = $validated['role'];
        $user->save();

        return response()->json(['message' => 'Berhasi!
        Update Data User']);
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return response()->json(['message' => 'Berhasil!
        Menghapus Data User']);
    }
}
