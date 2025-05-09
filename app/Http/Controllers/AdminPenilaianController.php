<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminPenilaianController extends Controller
{
    public function index()
    {
        return view('layouts.admin.daftar-penilaian-admin');
    }
    public function create()
    {
        return view('layouts.admin.add-penilaian-admin');
    }
}
