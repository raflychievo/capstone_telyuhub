<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\RequestEventController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\EditRequestController;
use App\Http\Controllers\Admin\UserController;

/*
|--------------------------------------------------------------------------
| PUBLIC
|--------------------------------------------------------------------------
*/
Route::get('/', fn () => view('welcome'));

// Auth pages
Route::get('/login', fn () => view('auth.login'))->name('login');
Route::get('/register', fn () => view('auth.register'))->name('register');

// Auth submit
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::prefix('forgot-password')->group(function () {
    // Show forgot password form (username + phone number)
    Route::get('/', [AuthController::class, 'showForgotPasswordForm'])
        ->name('auth.forgot-password');

    // Send 6-digit security code
    Route::post('/send-code', [AuthController::class, 'sendResetCode'])
        ->name('auth.send-reset-code');

    // Show verify security code form
    Route::get('/verify-code', [AuthController::class, 'showVerifyResetCodeForm'])
        ->name('auth.verify-reset-code');

    // Submit 6-digit code verification
    Route::post('/verify-code', [AuthController::class, 'verifyResetCode'])
        ->name('auth.verify-reset-code.submit');

    // Show reset password form
    Route::get('/reset-password', [AuthController::class, 'showResetPasswordForm'])
        ->name('auth.reset-password');

    // Submit new password
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->name('auth.reset-password.submit');
});

/*
|--------------------------------------------------------------------------
| USER ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/users/main', [MainController::class, 'userMain'])->name('users.main');

    // Profile
    Route::get('/users/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/users/profile', [ProfileController::class, 'update'])->name('profile.update');

    /*
    |--------------------------------------------------------------------------
    | USER — EVENT REQUESTS
    |--------------------------------------------------------------------------
    */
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

    Route::get('/users/event/show/{id}', [MainController::class, 'show'])
        ->name('users.events.show');

    Route::post('/events/{id}/bookmark', [MainController::class, 'toggleBookmark'])
        ->name('events.bookmark');

    Route::get('/events', [MainController::class, 'catalog'])
        ->name('users.events.catalog');

    Route::get('/events/search', [MainController::class, 'search'])
        ->name('users.events.search');

    Route::get('/users/bookmarks', [MainController::class, 'bookmarks'])
        ->name('users.bookmarks.index');

    /*
    |--------------------------------------------------------------------------
    | USER — EDIT REQUESTS
    |--------------------------------------------------------------------------
    */
    Route::get('/events/request-edit', [EditRequestController::class, 'requestEditTable'])
        ->name('users.events.requestEdit');

    Route::get('/events/{id}/edit-request', [EditRequestController::class, 'edit'])
        ->name('users.events.edit.request');

    Route::put('/events/{id}/edit-request', [EditRequestController::class, 'update'])
        ->name('users.events.update.request');
});

/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->group(function () {

    // Dashboard
    Route::get('/admin/dashboard', [AdminController::class, 'index'])
        ->name('admin.dashboard');

    // Users
    Route::get('/admin/users', [UserController::class, 'index'])
        ->name('admin.users');

    /*
    |--------------------------------------------------------------------------
    | ADMIN — EVENT REQUESTS
    |--------------------------------------------------------------------------
    */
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

    /*
    |--------------------------------------------------------------------------
    | ADMIN — EDIT REQUESTS
    |--------------------------------------------------------------------------
    */
    Route::get('/admin/edit-requests', [EditRequestController::class, 'editRequestsAdmin'])
        ->name('admin.editRequests');

    Route::post('/admin/edit-requests/{id}/approve', [EditRequestController::class, 'approveEdit'])
        ->name('admin.editRequests.approve');

    Route::post('/admin/edit-requests/{id}/reject', [EditRequestController::class, 'rejectEdit'])
        ->name('admin.editRequests.reject');
});
