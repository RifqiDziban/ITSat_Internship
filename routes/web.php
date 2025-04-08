<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.user.login');
});

Route::get('/login-admin', function () {
    return view('auth.admin.login');
});

Route::get('/admin', function () {
    return view('components.admin-layout');
})->middleware('auth')->name('admin');

Route::get('/data-user', [UserController::class, 'index'])->name('data-user');

Route::get('/user', function () {
    return view('components.user-layout');
})->middleware('auth')->name('user');


Route::get('/register', [AuthController::class, 'showRegistration'])->name('registration.show');
Route::post('/register', [AuthController::class, 'submitRegistration'])->name('registration.submit');


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login/submit', [AuthController::class, 'submitLogin'])->name('login.submit');

Route::middleware('auth')->group(function () {
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
});
