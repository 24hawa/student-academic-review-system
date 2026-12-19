<?php

use App\Http\Controllers\AcademicReviewRequestController;
use Illuminate\Support\Facades\Route;

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function () {
    return back();
})->name('login.attempt');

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
