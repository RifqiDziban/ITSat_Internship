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
        $users = User::where('role', 'user')
            ->with(['karyas' => function ($query) {
                $query->orderBy('updated_at', 'desc');
            }])
            ->whereHas('karyas')
            ->orderByDesc(function ($query) {
                $query->select('updated_at')
                    ->from('karyas')
                    ->whereColumn('user_id', 'users.id')
                    ->orderBy('updated_at', 'desc')
                    ->limit(1);
            })
            ->get();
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

    public function preview(Karya $karya)
    {
        $extension = pathinfo($karya->file_name, PATHINFO_EXTENSION);

        if (in_array(strtolower($extension), ['jpg', 'jpeg', 'pdf'])) {
            return response()->file(storage_path('app/public/' . $karya->file_path));
        }

        return redirect()->back()->with('error', 'File tidak dapat dipreview. Silakan download file untuk melihatnya.');
    }
}
