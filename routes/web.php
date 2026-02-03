<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\PengajuanController;
use App\Http\Controllers\DudiController;
use App\Http\Controllers\AdminController;


/*
|--------------------------------------------------------------------------
| ROUTE ROOT / LOGIN
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    if (Auth::check()) {
        $u = Auth::user();
        if ($u->role == 'siswa') return redirect()->route('dashboard');
        if ($u->role == 'dudi')  return redirect()->route('dudi.dashboard');
        if ($u->role == 'admin') return redirect()->route('admin.dashboard');
    }
    return redirect()->route('login');
});

Route::get('/login',  [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| ROUTE SISWA
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:siswa'])->group(function () {

    Route::get('/dashboard', [SiswaController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [SiswaController::class, 'showProfile'])->name('siswa.profile');
    Route::get('/profile/edit', [SiswaController::class, 'editProfile'])->name('siswa.profile.edit');
    Route::put('/profile/update', [SiswaController::class, 'updateProfile'])->name('siswa.profile.update');
    Route::get('/lowongan', [SiswaController::class, 'listLowongan'])->name('siswa.lowongan.list');
    Route::get('/lowongan/{id}', [SiswaController::class, 'showLowongan'])->name('siswa.lowongan.show');
    Route::post('/pengajuan/{id}/ajukan', [PengajuanController::class, 'ajukan'])->name('pengajuan.ajukan');
    Route::get('/riwayat', [PengajuanController::class, 'riwayat'])->name('siswa.riwayat');
});


/*
|--------------------------------------------------------------------------
| ROUTE DUDI
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:dudi'])->group(function () {

    Route::get('/dudi/dashboard', [DudiController::class, 'dashboard'])->name('dudi.dashboard');

    // PROFIL
    Route::get('/dudi/profile',        [DudiController::class, 'profile'])->name('dudi.profile');
    Route::get('/dudi/profile/edit',   [DudiController::class, 'editProfile'])->name('dudi.profile.edit');
    Route::put('/dudi/profile/update', [DudiController::class, 'updateProfile'])->name('dudi.profile.update');

    // LOWONGAN CRUD
    Route::get('/dudi/lowongan',            [\App\Http\Controllers\DudiLowonganController::class,'index'])->name('dudi.lowongan');
    Route::get('/dudi/lowongan/create',     [\App\Http\Controllers\DudiLowonganController::class,'create'])->name('dudi.lowongan.create');
    Route::post('/dudi/lowongan/store',     [\App\Http\Controllers\DudiLowonganController::class,'store'])->name('dudi.lowongan.store');
    Route::get('/dudi/lowongan/{id}/edit',  [\App\Http\Controllers\DudiLowonganController::class,'edit'])->name('dudi.lowongan.edit');
    Route::post('/dudi/lowongan/{id}/update',[\App\Http\Controllers\DudiLowonganController::class,'update'])->name('dudi.lowongan.update');
    Route::post('/dudi/lowongan/{id}/delete',[\App\Http\Controllers\DudiLowonganController::class,'delete'])->name('dudi.lowongan.delete');

    // PENGAJUAN MASUK
    Route::get('/dudi/pengajuan',              [DudiController::class, 'pengajuan'])->name('dudi.pengajuan');
    Route::post('/dudi/pengajuan/{id}/terima', [DudiController::class, 'terima'])->name('dudi.terima');
    Route::post('/dudi/pengajuan/{id}/tolak',  [DudiController::class, 'tolak'])->name('dudi.tolak');
});


/*
|--------------------------------------------------------------------------
| ROUTE ADMIN (FINAL)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth','role:admin'])->group(function () {

    /* DASHBOARD */
    Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');

    /*
    |--------------------------------------------------------------------------
    | MANAJEMEN USER + FILTER ?role=
    |--------------------------------------------------------------------------
    */
    Route::get('/admin/users',                [AdminController::class, 'users'])->name('admin.users');
    Route::get('/admin/users/create',         [AdminController::class, 'createUser'])->name('admin.users.create');
    Route::post('/admin/users/store',         [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::get('/admin/users/{id}/edit',      [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::post('/admin/users/{id}/update-profile',[AdminController::class, 'updateProfile'])->name('admin.users.updateProfile');
    Route::post('/admin/users/{id}/update',   [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::post('/admin/users/{id}/update-profile', [AdminController::class, 'updateProfile'])->name('admin.users.updateProfile');
    Route::post('/admin/users/update-role/{id}',    [AdminController::class, 'updateRole'])->name('admin.users.updateRole');
    Route::post('/admin/users/delete/{id}',         [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    Route::post('/admin/users/bulk-delete',     [AdminController::class,'bulkDelete'])->name('admin.users.bulkDelete');
    Route::post('/admin/verifikasi-dudi/bulk',[AdminController::class, 'bulkApproveDudi'])->name('admin.verifikasi.dudi.bulk');
    
    /*
    |--------------------------------------------------------------------------
    | IMPORT & EXPORT USER (DALAM 1 ROUTE)
    |--------------------------------------------------------------------------
    |
    | EXPORT -> ?role=siswa | dudi | all
    | Contoh: /admin/users/export?role=siswa
    |
    */
    Route::post('/admin/users/import', [AdminController::class, 'importUsers'])->name('admin.users.import');
    Route::get('/admin/users/export',  [AdminController::class, 'exportUsers'])->name('admin.users.export');


    /*
    |--------------------------------------------------------------------------
    | KARTU LOGIN (PDF) — support ?role=siswa|dudi|all
    |--------------------------------------------------------------------------
    */
    Route::get('/admin/generate-login-cards', [AdminController::class, 'generateLoginCards'])->name('admin.generate.login.cards');


    /*
    |--------------------------------------------------------------------------
    | VERIFIKASI DUDI
    |--------------------------------------------------------------------------
    */
    Route::get('/admin/verifikasi-dudi',                [AdminController::class, 'verifikasiDudi'])->name('admin.verifikasi_dudi');
    Route::post('/admin/verifikasi-dudi/approve/{id}',  [AdminController::class, 'approveDudi'])->name('admin.verifikasi.approve');
    Route::post('/admin/verifikasi-dudi/reject/{id}',   [AdminController::class, 'rejectDudi'])->name('admin.verifikasi.reject');


    /*
    |--------------------------------------------------------------------------
    | JURUSAN
    |--------------------------------------------------------------------------
    */
    Route::get('/admin/jurusan',               [AdminController::class, 'jurusan'])->name('admin.jurusan');
    Route::post('/admin/jurusan/store',        [AdminController::class, 'storeJurusan'])->name('admin.jurusan.store');
    Route::post('/admin/jurusan/{id}/update',  [AdminController::class, 'updateJurusan'])->name('admin.jurusan.update');
    Route::post('/admin/jurusan/{id}/delete',  [AdminController::class, 'deleteJurusan'])->name('admin.jurusan.delete');
});
