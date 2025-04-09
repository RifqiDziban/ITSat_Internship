<?php

use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserProfileController;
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

Route::get('/admin/profile', [AdminProfileController::class, 'update'])->middleware('auth')->name('profile-admin');
Route::get('/user/profile', [UserProfileController::class, 'update'])->middleware('auth')->name('profile-user');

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


Route::middleware(['auth'])->group(function () {
    Route::get('/profile/update', [UserProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/store', [UserProfileController::class, 'store'])->name('profile.store');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/profile/update', [AdminProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/store', [AdminProfileController::class, 'store'])->name('profile.store');
});
