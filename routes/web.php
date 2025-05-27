<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminProfileController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\UserDashboardController;
use App\Http\Controllers\UserPenilaianController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\AbsensiUserController;
use App\Http\Controllers\AbsensiAdminController;
use App\Http\Controllers\AdminPenilaianController;
use App\Http\Controllers\AdminPerencanaanController;
use App\Http\Controllers\UserPerencanaanController;
use App\Http\Controllers\JurnalUserController;
use App\Http\Controllers\JurnalAdminController;

use App\Http\Controllers\Reviewer\ReviewerDashboardController;
use App\Http\Controllers\Reviewer\ReviewerProfileController;
use App\Http\Controllers\Reviewer\ReviewerPerencanaanController;
use App\Http\Controllers\Reviewer\AbsensiReviewerController;
use App\Http\Controllers\Reviewer\ReviewerJurnalController;
use Illuminate\Support\Facades\Auth;

// Halaman login
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login/submit', [AuthController::class, 'submitLogin'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// USER ROUTES
Route::middleware(['auth', 'userOnly'])->group(function () {
    Route::get('/user', fn() => view('layouts.user.dashboard-user'))->name('user');

    Route::get('/user/profile', [UserProfileController::class, 'update'])->name('profile-user');
    Route::post('/user/profile/store', [UserProfileController::class, 'store'])->name('profile-user.store');

    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])->name('dashboard-user');

    Route::get('/user/perencanaan', [UserPerencanaanController::class, 'index'])->name('perencanaan-user');
    Route::get('/user/perencanaan/lengkapi', [UserPerencanaanController::class, 'lengkapi'])->name('user.perencanaan.lengkapi');
    Route::post('/user/perencanaan/store', [UserPerencanaanController::class, 'store'])->name('user.perencanaan.store');
    Route::put('/user/perencanaan/{id}/update', [UserPerencanaanController::class, 'update'])->name('user.perencanaan.update');

    Route::get('/user/absensi', [AbsensiUserController::class, 'index'])->name('absensi-user');
    Route::get('/user/absensi/create', [AbsensiUserController::class, 'create'])->name('add-absensi-user');
    Route::post('/user/absensi/store', [AbsensiUserController::class, 'store'])->name('store-absensi-user');

    Route::get('/user/jurnal', [JurnalUserController::class, 'index'])->name('jurnal-user');
    Route::post('/user/jurnal/store', [JurnalUserController::class, 'store'])->name('jurnal-user.store');
    Route::get('/user/jurnal/{jurnal}/edit', [JurnalUserController::class, 'edit'])->name('jurnal-user.edit');
    Route::put('/user/jurnal/{jurnal}/update', [JurnalUserController::class, 'update'])->name('jurnal-user.update');
    Route::get('/user/jurnal/{id}/{pekan}/detail', [JurnalUserController::class, 'detail'])->name('jurnal-user.detail');
    Route::get('/user/jurnal/{id}/{pekan}/create', [JurnalUserController::class, 'create'])->name('jurnal-user.create');

    Route::get('/user/nilai', [UserPenilaianController::class, 'nilai'])->name('nilai-user');
    Route::get('/user/sertifikat', [UserPenilaianController::class, 'sertifikat'])->name('sertifikat-user');
    Route::get('/user/download-nilai/{id}', [UserPenilaianController::class, 'downloadNilai'])->name('user.download.nilai');
    Route::get('/user/download-sertifikat/{id}', [UserPenilaianController::class, 'downloadSertifikat'])->name('user.download.sertifikat');
});

// ADMIN ROUTES
Route::middleware(['auth', 'adminOnly'])->group(function () {
    Route::get('/admin', fn() => view('layouts.admin.dashboard-admin'))->name('admin');

    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard-admin');
    Route::get('/dashboard/profile/{userId}', [AdminDashboardController::class, 'showProfile'])->name('dashboard.profile');

    Route::get('/admin/profile', [AdminProfileController::class, 'update'])->name('profile-admin');
    Route::post('/admin/profile/store', [AdminProfileController::class, 'store'])->name('profile-admin.store');

    Route::get('/admin/perencanaan', [AdminPerencanaanController::class, 'index'])->name('daftar-perencanaan');
    Route::get('/admin/perencanaan/{id}/edit', [AdminPerencanaanController::class, 'edit'])->name('edit-perencanaan');
    Route::put('/admin/perencanaan/{id}/update', [AdminPerencanaanController::class, 'update'])->name('admin.perencanaan.update');
    Route::delete('/admin/perencanaan/{id}/destroy', [AdminPerencanaanController::class, 'destroy'])->name('admin.perencanaan.destroy');

    Route::get('/admin/absensi/', [AbsensiAdminController::class, 'dataAbsen'])->name('data-absen-admin');
    Route::get('/admin/absensi/{userId}/list', [AbsensiAdminController::class, 'index'])->name('absensi-admin');
    Route::get('/admin/absensi/{id}/edit', [AbsensiAdminController::class, 'edit'])->name('edit-absensi-admin');
    Route::put('/admin/absensi/{id}/update', [AbsensiAdminController::class, 'update'])->name('update-absensi-admin');
    Route::delete('/admin/absensi/{id}/{userId}/destroy', [AbsensiAdminController::class, 'destroy'])->name('delete-absensi-admin');

    Route::get('/admin/jurnal', [JurnalAdminController::class, 'index'])->name('jurnal-admin');
    Route::get('/admin/jurnal/{id}/list', [JurnalAdminController::class, 'show'])->name('admin.list-jurnal');
    Route::get('/admin/jurnal/{id}/detail', [JurnalAdminController::class, 'showDetail'])->name('admin.detail-jurnal');

    Route::get('/admin/penilaian', [AdminPenilaianController::class, 'index'])->name('admin.penilaian.index');
    Route::get('/admin/penilaian/create/{perencanaan}', [AdminPenilaianController::class, 'create'])->name('admin.penilaian.create');
    Route::post('/admin/penilaian/store/{perencanaan}', [AdminPenilaianController::class, 'store'])->name('admin.penilaian.store');

    Route::get('/admin/daftar-users', [UserController::class, 'index'])->name('data-user');
    Route::get('/admin/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/admin/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/admin/users/store', [UserController::class, 'store'])->name('users.store');
    Route::get('/admin/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/admin/users/{id}/update', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');
});

// REVIEWER ROUTES
Route::middleware(['auth', 'reviewerOnly'])->group(function () {
    Route::get('/reviewer', fn() => view('layouts.reviewer.v-dashboard'))->name('reviewer');

    Route::get('/reviewer/dashboard', [ReviewerDashboardController::class, 'index'])->name('v-dashboard');
    Route::get('/reviewer/dashboard/profile/{userId}', [ReviewerDashboardController::class, 'showProfile'])->name('reviewer.dashboard.profile');

    Route::get('/reviewer/profile', [ReviewerProfileController::class, 'update'])->name('reviewer-profile');
    Route::post('/reviewer/profile/store', [ReviewerProfileController::class, 'store'])->name('reviewer-profile.store');

    Route::get('/reviewer/perencanaan', [ReviewerPerencanaanController::class, 'index'])->name('reviewer.daftar-perencanaan');
    Route::get('/reviewer/perencanaan/{id}/edit', [ReviewerPerencanaanController::class, 'edit'])->name('reviewer.edit-perencanaan');
    Route::put('/reviewer/perencanaan/{id}/update', [ReviewerPerencanaanController::class, 'update'])->name('reviewer.perencanaan.update');
    Route::delete('/reviewer/perencanaan/{id}/destroy', [ReviewerPerencanaanController::class, 'destroy'])->name('reviewer.perencanaan.destroy');

    Route::get('/reviewer/absensi/', [AbsensiReviewerController::class, 'dataAbsen'])->name('data-absen-reviewer');
    Route::get('/reviewer/absensi/{userId}/list', [AbsensiReviewerController::class, 'index'])->name('absensi-reviewer');
    Route::get('/reviewer/absensi/{id}/edit', [AbsensiReviewerController::class, 'edit'])->name('edit-absensi-reviewer');
    Route::put('/reviewer/absensi/{id}/update', [AbsensiReviewerController::class, 'update'])->name('update-absensi-reviewer');
    Route::delete('/reviewer/absensi/{id}/{userId}/destroy', [AbsensiReviewerController::class, 'destroy'])->name('delete-absensi-reviewer');

    Route::get('/reviewer/daftar-jurnal', [ReviewerJurnalController::class, 'index'])->name('v-daftar-jurnal');
    Route::get('/reviewer/jurnal/{id}/data', [ReviewerJurnalController::class, 'show'])->name('reviewer.v-data-jurnal-kegiatan');
    Route::get('/reviewer/jurnal/{id}/detail', [ReviewerJurnalController::class, 'showDetail'])->name('reviewer.v-detail-jurnal-kegiatan');
    Route::post('/reviewer/jurnal/{id}/comment', [ReviewerJurnalController::class, 'addComment'])->name('reviewer.add-comment');
    Route::post('/reviewer/journals/block/{block}', [ReviewerJurnalController::class, 'approveJournalBlock'])->name('reviewer.approve-journal-block');

});
