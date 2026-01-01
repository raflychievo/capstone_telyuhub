<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\RequestEventController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\MainController;

// ==========================
// PUBLIC
// ==========================
Route::get('/', function () {
    return view('welcome');
});

// Auth pages
Route::get('/login', fn() => view('auth.login'))->name('login');
Route::get('/register', fn() => view('auth.register'))->name('register');

// Auth submit
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================
// USER ROUTES
// ==========================
Route::middleware('auth')->group(function () {
    Route::get('/users/main', [EventController::class, 'userMain'])
    ->name('users.main');

    // Profile
    Route::get('/users/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/users/profile', [ProfileController::class, 'update'])->name('profile.update');

    // ==========================
    // USER — EVENT REQUEST ROUTES
    // ==========================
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


    Route::get('/events', [EventController::class, 'catalog'])->name('users.events.catalog');
    Route::get('/events/search', [EventController::class, 'search'])->name('users.events.search');


    Route::get('/users/bookmarks', [MainController::class, 'bookmarks'])
    ->name('users.bookmarks.index');
});


// ==========================
// ADMIN ROUTES
// ==========================
Route::middleware(['auth', 'admin'])->group(function () {

    // Dashboard
    Route::get('/admin/dashboard', [AdminController::class, 'index'])
        ->name('admin.dashboard');

    // ==========================
    // ADMIN — MANAGE EVENT REQUESTS
    // ==========================
    Route::get('/admin/event-requests', [RequestEventController::class, 'indexAdmin'])
        ->name('admin.requests');

    Route::post('/admin/event-requests/{id}/approve', [RequestEventController::class, 'approve'])
        ->name('admin.requests.approve');

    Route::post('/admin/event-requests/{id}/reject', [RequestEventController::class, 'reject'])
        ->name('admin.requests.reject');

    Route::get('/admin/posted-events', [RequestEventController::class, 'managePostedEvents'])
        ->name('admin.events');

    Route::delete('/admin/posted-events/{id}', [RequestEventController::class, 'deleteEvent'])
        ->name('admin.events.delete');
});
