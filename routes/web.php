<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\RequestEventController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\Admin\UserController;


/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    return view('welcome');
});

// Auth pages
Route::get('/login', fn () => view('auth.login'))->name('login');
Route::get('/register', fn () => view('auth.register'))->name('register');

// Auth submit
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


/*
|--------------------------------------------------------------------------
| USER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    // User main page
    Route::get('/users/main', [EventController::class, 'userMain'])
        ->name('users.main');

    // Profile
    Route::get('/users/profile', [ProfileController::class, 'index'])
        ->name('profile.index');

    Route::put('/users/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    // User Event Requests
    Route::get('/users/events', [RequestEventController::class, 'index'])
        ->name('users.events.index');

    Route::get('/users/events/request/create', [RequestEventController::class, 'create'])
        ->name('users.events.create');

    Route::post('/users/events/request/store', [RequestEventController::class, 'store'])
        ->name('users.events.store');

    Route::get('/events/publish/{id}', [RequestEventController::class, 'showPublishForm'])
        ->name('users.events.publish.form');

    Route::post('/events/publish/{id}', [RequestEventController::class, 'publishEvent'])
        ->name('users.events.publish');

    Route::get('/users/event/show/{id}', [EventController::class, 'show'])
        ->name('users.events.show');

    Route::post('/events/{id}/bookmark', [EventController::class, 'toggleBookmark'])
        ->name('events.bookmark');
});


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminController::class, 'index'])
        ->name('admin.dashboard');

    // 👇 USERS (INI YANG TADI KURANG)
    Route::get('/users', [AdminController::class, 'users'])
        ->name('admin.users.index');
    Route::get('/admin/users', [UserController::class, 'index'])
        ->name('admin.users.index');

    // Event Requests
    Route::get('/event-requests', [RequestEventController::class, 'indexAdmin'])
        ->name('admin.requests');

    Route::post('/event-requests/{id}/approve', [RequestEventController::class, 'approve'])
        ->name('admin.requests.approve');

    Route::post('/event-requests/{id}/reject', [RequestEventController::class, 'reject'])
        ->name('admin.requests.reject');

    // Posted Events
    Route::get('/posted-events', [RequestEventController::class, 'managePostedEvents'])
        ->name('admin.events');

    Route::delete('/posted-events/{id}', [RequestEventController::class, 'deleteEvent'])
        ->name('admin.events.delete');
});
