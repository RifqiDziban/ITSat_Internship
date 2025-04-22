<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DaftarPerencanaanKegiatanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\UserLogKegiatanController;
use App\Http\Controllers\UserPenilaianController;
use App\Http\Controllers\UserPerencanaanKegiatanController;
use App\Http\Controllers\UserProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;

// Halaman login
Route::get('/', fn() => view('auth.user.login'));
Route::get('/login-admin', fn() => view('auth.admin.login'))->name('login-admin');

// Login & Register
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login/submit', [AuthController::class, 'submitLogin'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'showRegistration'])->name('registration.show');
Route::post('/register', [AuthController::class, 'submitRegistration'])->name('registration.submit');

// USER ROUTES
Route::middleware(['auth', 'userOnly'])->group(function () {
    Route::get('/user', fn() => view('layouts.user.dashboard-user'))->name('user');

    Route::get('/user/profile', [UserProfileController::class, 'update'])->name('profile-user');
    Route::post('/user/profile', [UserProfileController::class, 'store'])->name('profile-user.store');

    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])->name('dashboard-user');

    Route::get('/user/perencanaan-kegiatan', [UserPerencanaanKegiatanController::class, 'index'])->name('perencanaan-user');

    Route::get('/user/log-kegiatan', [UserLogKegiatanController::class, 'index'])->name('log-kegiatan-user');
    Route::get('/user/absensi', [UserLogKegiatanController::class, 'viewAbsensi'])->name('absensi-user');
    Route::get('/user/absensi/add', [UserLogKegiatanController::class, 'createAbsensi'])->name('add-absensi-user');
    Route::get('/user/absensi/edit', [UserLogKegiatanController::class, 'editAbsensi'])->name('edit-absensi-user');
    Route::get('/user/jurnal', [UserLogKegiatanController::class, 'viewJurnal'])->name('jurnal-user');
    Route::get('/user/jurnal/add', [UserLogKegiatanController::class, 'createJurnal'])->name('add-jurnal-user');
    Route::get('/user/jurnal/edit', [UserLogKegiatanController::class, 'editJurnal'])->name('edit-jurnal-user');

    Route::get('/user/nilai', [UserPenilaianController::class, 'viewNilai'])->name('nilai-user');
    Route::get('/user/sertifikat', [UserPenilaianController::class, 'viewSertifikat'])->name('sertifikat-user');
});

// ADMIN ROUTES
Route::middleware(['auth', 'adminOnly'])->group(function () {
    Route::get('/admin', fn() => view('layouts.admin.dashboard-admin'))->name('admin');

    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard-admin');

    Route::get('/admin/profile', [AdminProfileController::class, 'update'])->name('profile-admin');
    Route::post('/admin/profile', [AdminProfileController::class, 'store'])->name('profile-admin.store');

    Route::get('/admin/daftar-perencanaan', [DaftarPerencanaanKegiatanController::class, 'index'])->name('daftar-perencanaan');
    Route::get('/admin/daftar-perencanaan/edit', [DaftarPerencanaanKegiatanController::class, 'editPerencanaan'])->name('edit-perencanaan');

    Route::get('/data-user', [UserController::class, 'index'])->name('data-user');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
});
