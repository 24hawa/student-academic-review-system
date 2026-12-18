<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ReviewRequestController;


Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function () {
    return back();
})->name('login.attempt');

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/requests', [ReviewRequestController::class, 'index'])->name('requests.index');
    Route::get('/requests/{reviewRequest}', [ReviewRequestController::class, 'show'])->name('requests.show');
    Route::post('/requests/{reviewRequest}/decision', [ReviewRequestController::class, 'decide'])->name('requests.decide');
});
