<?php

namespace App\Http\Controllers\Reviewer;

use App\Http\Controllers\Controller;
use App\Models\Perencanaan;
use Illuminate\Http\Request;

class ReviewerPerencanaanController extends Controller
{
    public function index()
    {
        $perencanaans = Perencanaan::all();
        return view('layouts.reviewer.v-daftar-perencanaan', compact('perencanaans'));
    }
}
