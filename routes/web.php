<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AbsensiController;
use Illuminate\Support\Facades\Auth;

Route::get('/', function () {
    return view('welcome');
});

// AUTH
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', function () {
    Auth::logout();
    return redirect('/login');
})->name('logout');
Route::get('/logout', [AuthController::class, 'logout'])->middleware('auth');

// DASHBOARD
Route::get('/dashboard', function () {
    return view('dashboard.index');
})->middleware('auth');

// USER
Route::resource('/users', UserController::class)->middleware('auth');

// DASHBOARD CONTROLLER
Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::get('/absensi',        [AbsensiController::class, 'index']);
    Route::get('/absensi/create', [AbsensiController::class, 'create']);
    Route::post('/absensi',       [AbsensiController::class, 'store']);
    Route::get('/absensi/{id}/edit', [AbsensiController::class, 'edit']);
    Route::put('/absensi/{id}',   [AbsensiController::class, 'update']);
    Route::delete('/absensi/{id}',[AbsensiController::class, 'destroy']);

});
