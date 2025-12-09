<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::get('/register', function () {
    return view('auth.register');
})->name('register');

Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/users/main', function () {
    return view('users.main');
})->middleware('auth')->name('users.main');

Route::middleware('auth')->group(function () {
    Route::get('/users/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/users/profile', [ProfileController::class, 'update'])->name('profile.update');
});
