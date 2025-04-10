<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AdminProfileController extends Controller
{
    public function update()
    {
        return view('layouts.admin.profile-admin');
    }
}
