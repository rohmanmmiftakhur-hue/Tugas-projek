<?php

use App\Http\Controllers\KaryawanController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AdminController;

Route::get('/', function () {
    return Auth::check() ? redirect()->route('dashboard') : redirect()->route('login');
});

Route::get('/login', [App\Http\Controllers\LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [App\Http\Controllers\LoginController::class, 'login'])->name('auth.login');
Route::post('/logout', [App\Http\Controllers\LoginController::class, 'logout'])->name('auth.logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', function () {
        return view('Dashboard');
    })->name('dashboard');

    Route::get('/karyawan', [KaryawanController::class, 'index'])->name('karyawan.index');
    Route::get('karyawan/create', function () {
        return view('karyawan.karyawan-create');
    })->name('karyawan.create');

    Route::post('/karyawan', [KaryawanController::class, 'store'])->name('karyawan.store');

    Route::get('/karyawan/{karyawan}/edit', [KaryawanController::class, 'edit'])->name('karyawan.edit');
    Route::put('/karyawan/{karyawan}', [KaryawanController::class, 'update'])->name('karyawan.update');
    Route::delete('/karyawan/{karyawan}', [KaryawanController::class, 'destroy'])->name('karyawan.delete');

    Route::get('/karyawan/cari', [KaryawanController::class, 'search'])->name('karyawan.cari');

    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');
    Route::get('admin/create', [AdminController::class, 'create'])->name('admin.create');

    Route::post('/admin', [AdminController::class, 'store'])->name('admin.store');

    Route::get('/admin/{admin}/edit', [AdminController::class, 'edit'])->name('admin.edit');
    Route::put('/admin/{admin}', [AdminController::class, 'update'])->name('admin.update');
    Route::delete('/admin/{admin}', [AdminController::class, 'destroy'])->name('admin.delete');
});
