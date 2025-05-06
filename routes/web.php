<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\UserController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\UserLogKegiatanController;
use App\Http\Controllers\UserPenilaianController;

use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\AbsensiUserController;
use App\Http\Controllers\AbsensiAdminController;
use App\Http\Controllers\AdminPenilaianController;
use App\Http\Controllers\AdminPerencanaanController;
use App\Http\Controllers\UserPerencanaanController;

use App\Http\Controllers\JurnalUserController;
use App\Http\Controllers\JurnalAdminController;

use Illuminate\Support\Facades\Auth;

// Halaman login
Route::get('/', fn() => view('auth.user.login'))->name('login-user');;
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

    Route::get('/perencanaan-user', [UserPerencanaanController::class, 'index'])->name('perencanaan-user');
    Route::get('/user/lengkapi-perencanaan', [UserPerencanaanController::class, 'lengkapi'])->name('user.perencanaan.lengkapi');
    Route::post('/user/perencanaan', [UserPerencanaanController::class, 'store'])->name('user.perencanaan.store');
    Route::put('/user/perencanaan/{id}', [UserPerencanaanController::class, 'update'])->name('user.perencanaan.update');

    Route::get('/user/absensi', [AbsensiUserController::class, 'index'])->name('absensi-user');
    Route::get('/user/absensi/create', [AbsensiUserController::class, 'create'])->name('add-absensi-user');
    Route::post('/user/absensi', [AbsensiUserController::class, 'store'])->name('store-absensi-user');

    Route::get('/jurnal-user', [JurnalUserController::class, 'index'])->name('jurnal-user');
    Route::post('/jurnal-user', [JurnalUserController::class, 'store'])->name('jurnal-user.store');
    Route::put('/jurnal-user/{id}/{pekan}', [JurnalUserController::class, 'update'])->name('jurnal-user.update');
    Route::get('/jurnal-user/{id}/{pekan}/detail', [JurnalUserController::class, 'detail'])->name('jurnal-user.detail');
    Route::get('/jurnal-user/{id}/{pekan}/create', [JurnalUserController::class, 'create'])->name('jurnal-user.create');

    Route::get('/user/penilaian', [UserPenilaianController::class, 'index'])->name('penilaian-user');
    Route::get('/user/nilai', [UserPenilaianController::class, 'viewNilai'])->name('nilai-user');
    Route::get('/user/sertifikat', [UserPenilaianController::class, 'viewSertifikat'])->name('sertifikat-user');
});

// ADMIN ROUTES
Route::middleware(['auth', 'adminOnly'])->group(function () {
    Route::get('/admin', fn() => view('layouts.admin.dashboard-admin'))->name('admin');

    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard-admin');

    Route::get('/admin/profile', [AdminProfileController::class, 'update'])->name('profile-admin');
    Route::post('/admin/profile', [AdminProfileController::class, 'store'])->name('profile-admin.store');

    Route::get('/admin/data-user', [UserController::class, 'index'])->name('data-user');

    Route::get('/admin/daftar-perencanaan', [AdminPerencanaanController::class, 'index'])->name('daftar-perencanaan');
    Route::get('/admin/perencanaan/{id}/edit', [AdminPerencanaanController::class, 'edit'])->name('edit-perencanaan');
    Route::put('/admin/perencanaan/{id}', [AdminPerencanaanController::class, 'update'])->name('admin.perencanaan.update');
    Route::delete('/admin/perencanaan/{id}', [AdminPerencanaanController::class, 'destroy'])->name('admin.perencanaan.destroy');

    Route::get('/admin/absensi/{userId}', [AbsensiAdminController::class, 'index'])->name('absensi-admin');
    Route::get('/admin/absensi/{id}/edit', [AbsensiAdminController::class, 'edit'])->name('edit-absensi-admin');
    Route::put('/admin/absensi/{id}', [AbsensiAdminController::class, 'update'])->name('update-absensi-admin');
    Route::delete('/absensi-admin/{id}/{userId}', [AbsensiAdminController::class, 'destroy'])->name('delete-absensi-admin');


    Route::get('/admin/daftar-penilaian', [AdminPenilaianController::class, 'index'])->name('daftar-penilaian-admin');
    Route::get('/absensi/admin/data', [AbsensiAdminController::class, 'dataAbsen'])->name('data-absen-admin');

    Route::get('/admin/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/admin/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/admin/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/admin/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/admin/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');


    Route::get('/jurnal-admin', [JurnalAdminController::class, 'index'])->name('jurnal-admin');
    Route::get('/jurnal-admin/{id}/list', [JurnalAdminController::class, 'show'])->name('admin.list-jurnal');
    Route::get('/jurnal-admin/{id}/detail', [JurnalAdminController::class, 'showDetail'])->name('admin.detail-jurnal');
    Route::get('/jurnal-admin/{id}/komentar', [JurnalAdminController::class, 'komentarForm'])->name('admin.komentar');
    Route::post('/jurnal-admin/{id}/komentar', [JurnalAdminController::class, 'storeKomentar'])->name('admin.store-komentar');
    Route::get('/jurnal-admin/{id}/edit-komentar', [JurnalAdminController::class, 'editKomentar'])->name('admin.edit-komentar');
    Route::put('/jurnal-admin/{id}/update-komentar', [JurnalAdminController::class, 'updateKomentar'])->name('admin.update-komentar');
    Route::delete('/jurnal-admin/{id}/delete-komentar', [JurnalAdminController::class, 'deleteKomentar'])->name('admin.delete-komentar');


});
