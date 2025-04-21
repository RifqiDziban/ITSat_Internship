<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DaftarPerencanaanKegiatanController extends Controller
{
    public function index()
    {
        return view('layouts.admin.daftar-perencanaan');
    }
    public function editPerencanaan()
    {
        return view('layouts.admin.edit-perencanaan');
    }
}
