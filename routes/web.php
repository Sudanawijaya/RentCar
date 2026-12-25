<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Dashboard\ControllerUser;
use App\Http\Controllers\Dashboard\ControllerDashboard;
use App\Http\Controllers\Dashboard\ControllerCars;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\MainPage\AfterController;

// Route ke halaman utama yang akan menampilkan form login
Route::get('/', [AuthController::class, 'indexLogin'])->name('login');

// Rute untuk tampilan login (GET) dan aksi login (POST)
Route::get('/login', [AuthController::class, 'indexLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Rute untuk registrasi (GET dan POST)
Route::get('/register', [AuthController::class, 'indexRegister'])->name('register');
Route::post('/register', [AuthController::class, 'store'])->name('register.store');

// Rute khusus untuk admin yang sudah login untuk mengakses dashboard dan CRUD rentals

Route::get('/dashboard', [ControllerDashboard::class, 'indexdashboard'])->name('dashboard');
Route::resource('rentals', ControllerDashboard::class);
Route::resource('user', ControllerUser::class);
Route::resource('cars', ControllerCars::class);
Route::resource('after', AfterController::class);
Route::post('logout', [AuthController::class, 'logout'])->name('auth.logout');

Route::get('/mainpage', [AfterController::class, 'index'])->name('user.home');


// Rute lain yang dapat diakses semua pengguna yang login
Route::get('/charts', function () {
    return view('charts');
})->name('charts');

Route::get('/struk', [AfterController::class, 'indexstruk'])->name('indexstruk');

// Rute untuk tampilan tabel rentals
Route::get('/tables', [ControllerDashboard::class, 'index'])->name('rentals.tables');

