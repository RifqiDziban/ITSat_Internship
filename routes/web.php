<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Route::get('/admin', function () {
    return view('components.admin-layout');
});

Route::get('/data-user', function () {
    return view('layouts.admin.data-user');
})->name('data-user');

Route::get('/user', function () {
    return view('components.user-layout');
});
