<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserLogKegiatanController extends Controller
{
    public function index()
    {
        return view('layouts.user.log-kegiatan-user');
    }
    public function viewAbsensi()
    {
        return view('layouts.user.absensi-user');
    }
    public function createAbsensi()
    {
        return view('layouts.user.add-absensi-user');
    }
    public function editAbsensi()
    {
        return view('layouts.user.edit-absensi-user');
    }

    public function viewJurnal()
    {
        return view('layouts.user.jurnal-user');
    }
    public function createJurnal()
    {
        return view('layouts.user.add-jurnal-user');
    }
    public function editJurnal()
    {
        return view('layouts.user.edit-jurnal-user');
    }
}
