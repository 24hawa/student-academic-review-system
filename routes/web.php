<?php

use App\Http\Controllers\AcademicReviewRequestController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ReviewRequestController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Auth\RegisterController;


// FR1: login and logout
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');
Route::get('/home', fn () => view('home'))->middleware('auth')->name('home');

Route::middleware('auth')->group(function () {

    Route::get('/academic-review', [AcademicReviewRequestController::class, 'index'])
        ->name('academic-review.index');

    Route::get('/academic-review/create', [AcademicReviewRequestController::class, 'create'])
        ->name('academic-review.create');

    Route::post('/academic-review', [AcademicReviewRequestController::class, 'store'])
        ->name('academic-review.store');

    Route::put('/academic-review/{id}', [AcademicReviewRequestController::class, 'update'])
        ->name('academic-review.update');

    Route::delete('/academic-review/{id}', [AcademicReviewRequestController::class, 'destroy'])
        ->name('academic-review.destroy');

});

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/requests', [ReviewRequestController::class, 'index'])->name('requests.index');
    Route::get('/requests/{reviewRequest}', [ReviewRequestController::class, 'show'])->name('requests.show');
    Route::post('/requests/{reviewRequest}/decision', [ReviewRequestController::class, 'decide'])->name('requests.decide');
});

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register'])->name('register.store');
