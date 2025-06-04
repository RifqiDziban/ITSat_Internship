<?php

namespace App\Http\Controllers\Reviewer;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\User;

class ReviewerAbsensiController extends Controller
{
    public function index($userId = null)
    {
        if ($userId) {
            $absensis = Absensi::where('user_id', $userId)
                ->with(['user', 'perencanaan'])
                ->orderBy('tanggal', 'asc')
                ->get();
        } else {
            $absensis = Absensi::with(['user', 'perencanaan'])
                ->orderBy('tanggal', 'asc')
                ->get();
        }

        return view('layouts.reviewer.v-absensi', compact('absensis'));
    }

        public function dataAbsen()
        {
            $users = User::has('absensis')->with('profile')->get();
            return view('layouts.reviewer.v-data-absen', compact('users'));
        }

    public function show($id)
    {
        $absensis = Absensi::where('user_id', $id)
            ->with('perencanaan')
            ->orderBy('tanggal', 'asc')
            ->get();

        return view('absensi-reviewer', compact('absensis'));
    }
}
