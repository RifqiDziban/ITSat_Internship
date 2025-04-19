<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserPenilaianController extends Controller
{
    public function viewNilai()
    {
        return view('layouts.user.nilai-user');
    }
    public function viewSertifikat()
    {
        return view('layouts.user.sertifikat-user');
    }
}
