<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AdminLoginController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FaskesAdminController;
use App\Http\Controllers\Admin\FaskesRequestAdminController;

Route::get('/', function () {
    return view('landing');
});

Route::get('/peta', function () {
    return view('webgis');
});

Route::get('/home', function () {
    return redirect('/admin');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AdminLoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [AdminLoginController::class, 'login']);
});

Route::post('/logout', [AdminLoginController::class, 'logout'])->middleware('auth');

Route::middleware('auth')->group(function () {
    Route::get('/admin', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::get('/admin/requests', [FaskesRequestAdminController::class, 'index']);
    Route::post('/admin/requests/{id}/approve', [FaskesRequestAdminController::class, 'approve']);
    Route::post('/admin/requests/{id}/reject', [FaskesRequestAdminController::class, 'reject']);

    Route::get('/admin/faskes', [FaskesAdminController::class, 'index']);
    Route::get('/admin/faskes/create', [FaskesAdminController::class, 'create']);
    Route::post('/admin/faskes', [FaskesAdminController::class, 'store']);
    Route::get('/admin/faskes/{id}/edit', [FaskesAdminController::class, 'edit']);
    Route::put('/admin/faskes/{id}', [FaskesAdminController::class, 'update']);
    Route::delete('/admin/faskes/{id}', [FaskesAdminController::class, 'destroy']);
});