<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserProfileController extends Controller
{
    public function update()
    {
        return view('layouts.user.profile-user');
    }
}

