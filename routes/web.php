<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\Admin\AdminAbsensiController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminDataUserController;
use App\Http\Controllers\Admin\AdminJurnalKegiatanController;
use App\Http\Controllers\Admin\AdminPerencanaanController;
use App\Http\Controllers\Admin\AdminProfileController;
use App\Http\Controllers\Admin\AdminDaftarKaryaController;

use App\Http\Controllers\User\UserDashboardController;
use App\Http\Controllers\User\UserProfileController;
use App\Http\Controllers\User\UserPerencanaanController;
use App\Http\Controllers\User\UserAbsensiController;
use App\Http\Controllers\User\UserJurnalKegiatanController;
use App\Http\Controllers\User\UserUploadKaryaController;

use App\Http\Controllers\Reviewer\ReviewerDashboardController;
use App\Http\Controllers\Reviewer\ReviewerProfileController;
use App\Http\Controllers\Reviewer\ReviewerPerencanaanController;
use App\Http\Controllers\Reviewer\ReviewerAbsensiController;
use App\Http\Controllers\Reviewer\ReviewerDaftarKaryaController;
use App\Http\Controllers\Reviewer\ReviewerJurnalController;
use Illuminate\Support\Facades\Auth;

// Halaman login
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login/submit', [AuthController::class, 'submitLogin'])
    ->middleware('throttle:login')
    ->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// USER ROUTES
Route::middleware(['auth', 'userOnly'])->group(function () {
    Route::get('/user', fn() => view('layouts.user.user-dashboard'))->name('user');

    Route::get('/user/profile', [UserProfileController::class, 'update'])->name('user-profile');
    Route::post('/user/profile/store', [UserProfileController::class, 'store'])->name('user-profile.store');

    Route::get('/user/dashboard', [UserDashboardController::class, 'index'])->name('user-dashboard');

    Route::get('/user/perencanaan', [UserPerencanaanController::class, 'index'])->name('user-perencanaan');
    Route::get('/user/perencanaan/lengkapi', [UserPerencanaanController::class, 'lengkapi'])->name('user.lengkapi.perencanaan');
    Route::post('/user/perencanaan/store', [UserPerencanaanController::class, 'store'])->name('user.perencanaan.store');
    Route::put('/user/perencanaan/{id}/update', [UserPerencanaanController::class, 'update'])->name('user.perencanaan.update');

    Route::get('/user/absensi', [UserAbsensiController::class, 'index'])->name('user-absensi');
    Route::get('/user/absensi/add', [UserAbsensiController::class, 'add'])->name('user-add-absensi');
    Route::post('/user/absensi/store', [UserAbsensiController::class, 'store'])->name('user-store-absensi');

    Route::get('/user/jurnal', [UserJurnalKegiatanController::class, 'index'])->name('user-jurnal-kegiatan');
    Route::get('/user/jurnal/{id}/{pekan}/add', [UserJurnalKegiatanController::class, 'add'])->name('user-jurnal-kegiatan.add');
    Route::post('/user/jurnal/store', [UserJurnalKegiatanController::class, 'store'])->name('user-jurnal-kegiatan.store');
    Route::get('/user/jurnal/{jurnal}/edit', [UserJurnalKegiatanController::class, 'edit'])->name('user-jurnal-kegiatan.edit');
    Route::put('/user/jurnal/{jurnal}/update', [UserJurnalKegiatanController::class, 'update'])->name('user-jurnal-kegiatan.update');
    Route::get('/user/jurnal/{id}/{pekan}/detail', [UserJurnalKegiatanController::class, 'detail'])->name('user-jurnal-kegiatan.detail');

    Route::get('/user/daftar-karya', [UserUploadKaryaController::class, 'index'])->name('user-upload-karya-magang');
    Route::post('/user/daftar-karya/store', [UserUploadKaryaController::class, 'store'])->name('user-upload-karya.store');
    Route::delete('/user/daftar-karya/{id}', [UserUploadKaryaController::class, 'destroy'])->name('user-delete-karya');
});

// ADMIN ROUTES
Route::middleware(['auth', 'adminOnly'])->group(function () {
    Route::get('/admin', fn() => view('layouts.admin.admin-dashboard'))->name('admin');

    Route::get('/admin/dashboard', [AdminDashboardController::class, 'index'])->name('admin-dashboard');
    Route::get('/dashboard/profile/{userId}', [AdminDashboardController::class, 'showProfile'])->name('dashboard.profile');
    Route::get('/admin/dashboard/data', [AdminDashboardController::class, 'getData'])->name('admin.dashboard.data');

    Route::get('/admin/profile', [AdminProfileController::class, 'update'])->name('profile-admin');
    Route::post('/admin/profile/store', [AdminProfileController::class, 'store'])->name('profile-admin.store');

    Route::get('/admin/perencanaan', [AdminPerencanaanController::class, 'index'])->name('admin-daftar-perencanaan');
    Route::get('/admin/perencanaan/{id}/edit', [AdminPerencanaanController::class, 'edit'])->name('admin-edit-perencanaan');
    Route::put('/admin/perencanaan/{id}/update', [AdminPerencanaanController::class, 'update'])->name('admin.perencanaan.update');
    Route::delete('/admin/perencanaan/{id}/destroy', [AdminPerencanaanController::class, 'destroy'])->name('admin.perencanaan.destroy');

    Route::get('/admin/daftar-absensi/', [AdminAbsensiController::class, 'dataAbsen'])->name('admin-daftar-absensi');
    Route::get('/admin/absensi/{userId}/list', [AdminAbsensiController::class, 'index'])->name('admin-data-absensi');
    Route::get('/admin/absensi/{id}/edit', [AdminAbsensiController::class, 'edit'])->name('admin-edit-absensi');
    Route::put('/admin/absensi/{id}/update', [AdminAbsensiController::class, 'update'])->name('admin-update-absensi');
    Route::delete('/admin/absensi/{id}/{userId}/destroy', [AdminAbsensiController::class, 'destroy'])->name('admin-delete-absensi');
    Route::get('/admin/absensi/{userId}/download-rekap', [AdminAbsensiController::class, 'downloadAbsensiRekap'])->name('admin-download-rekap-absensi');

    Route::get('/admin/daftar-jurnal', [AdminJurnalKegiatanController::class, 'index'])->name('admin-daftar-jurnal-kegiatan');
    Route::get('/admin/jurnal/{id}/data', [AdminJurnalKegiatanController::class, 'show'])->name('admin-data-jurnal-kegiatan');
    Route::get('/admin/jurnal/{id}/detail', [AdminJurnalKegiatanController::class, 'showDetail'])->name('admin-detail-jurnal-kegiatan');
    Route::get('/admin/jurnal-kegiatan/edit/{id}', [AdminJurnalKegiatanController::class, 'edit'])->name('admin-edit-jurnal-kegiatan');
    Route::put('/admin/jurnal-kegiatan/update/{id}', [AdminJurnalKegiatanController::class, 'update'])->name('admin-update-jurnal-kegiatan');
    Route::delete('/admin/jurnal-kegiatan/delete/{id}', [AdminJurnalKegiatanController::class, 'destroy'])->name('admin-delete-jurnal-kegiatan');
    Route::get('/admin/jurnal-kegiatan/{id}/download-rekap', [AdminJurnalKegiatanController::class, 'downloadRekap'])->name('admin-download-rekap-jurnal');
    Route::post('/admin/jurnal-kegiatan/{id}/archive', [AdminJurnalKegiatanController::class, 'archive'])->name('admin-archive-jurnal-kegiatan');
    Route::post('/admin/jurnal-kegiatan/{id}/unarchive', [AdminJurnalKegiatanController::class, 'unarchive'])->name('admin-unarchive-jurnal-kegiatan');

    Route::get('/admin/daftar-karya', [AdminDaftarKaryaController::class, 'index'])->name('admin-daftar-karya-magang');
    Route::get('/admin/daftar-karya/{user}', [AdminDaftarKaryaController::class, 'show'])->name('admin-daftar-karya.show');
    Route::get('/admin/daftar-karya/{karya}/download', [AdminDaftarKaryaController::class, 'download'])->name('admin-daftar-karya.download');
    Route::get('/admin/daftar-karya/{karya}/preview', [AdminDaftarKaryaController::class, 'preview'])->name('admin-daftar-karya.preview');

    Route::get('/admin/daftar-users', [AdminDataUserController::class, 'index'])->name('admin-daftar-user');
    Route::get('/admin/users', [AdminDataUserController::class, 'index'])->name('users.index');
    Route::get('/admin/users/add', [AdminDataUserController::class, 'add'])->name('users.add');
    Route::post('/admin/users/store', [AdminDataUserController::class, 'store'])->name('users.store');
    Route::get('/admin/users/{id}/edit', [AdminDataUserController::class, 'edit'])->name('users.edit');
    Route::put('/admin/users/{id}/update', [AdminDataUserController::class, 'update'])->name('users.update');
    Route::delete('/admin/users/{id}', [AdminDataUserController::class, 'destroy'])->name('users.destroy');
});

// REVIEWER ROUTES
Route::middleware(['auth', 'reviewerOnly'])->group(function () {
    Route::get('/reviewer', fn() => view('layouts.reviewer.v-dashboard'))->name('reviewer');

    Route::get('/reviewer/dashboard', [ReviewerDashboardController::class, 'index'])->name('v-dashboard');
    Route::get('/reviewer/dashboard/profile/{userId}', [ReviewerDashboardController::class, 'showProfile'])->name('reviewer.dashboard.profile');

    Route::get('/reviewer/profile', [ReviewerProfileController::class, 'update'])->name('reviewer-profile');
    Route::post('/reviewer/profile/store', [ReviewerProfileController::class, 'store'])->name('reviewer-profile.store');

    Route::get('/reviewer/perencanaan', [ReviewerPerencanaanController::class, 'index'])->name('reviewer.daftar-perencanaan');

    Route::get('/reviewer/absensi/', [ReviewerAbsensiController::class, 'dataAbsen'])->name('data-absen-reviewer');
    Route::get('/reviewer/absensi/{userId}/list', [ReviewerAbsensiController::class, 'index'])->name('absensi-reviewer');


    Route::get('/reviewer/daftar-jurnal', [ReviewerJurnalController::class, 'index'])->name('v-daftar-jurnal');
    Route::get('/reviewer/jurnal/{id}/data', [ReviewerJurnalController::class, 'show'])->name('reviewer.v-data-jurnal-kegiatan');
    Route::get('/reviewer/jurnal/{id}/detail', [ReviewerJurnalController::class, 'showDetail'])->name('reviewer.v-detail-jurnal-kegiatan');
    Route::post('/reviewer/jurnal/{id}/comment', [ReviewerJurnalController::class, 'addComment'])->name('reviewer.add-comment');
    Route::post('/reviewer/journals/block/{block}', [ReviewerJurnalController::class, 'approveJournalBlock'])->name('reviewer.approve-journal-block');

    Route::get('/reviewer/daftar-karya', [ReviewerDaftarKaryaController::class, 'index'])->name('v-daftar-karya-magang');
    Route::get('/reviewer/daftar-karya/{user}', [ReviewerDaftarKaryaController::class, 'show'])->name('reviewer-daftar-karya.show');
    Route::get('/reviewer/daftar-karya/{karya}/download', [ReviewerDaftarKaryaController::class, 'download'])->name('reviewer-daftar-karya.download');
    Route::get('/reviewer/daftar-karya/{karya}/preview', [ReviewerDaftarKaryaController::class, 'preview'])->name('reviewer-daftar-karya.preview');
});
