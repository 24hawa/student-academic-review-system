<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ReviewRequestController;
use Illuminate\Support\Facades\Auth;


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

if (app()->environment('local')) {
    Route::get('/dev-login-admin', function () {
        Auth::login(\App\Models\User::where('email', 'admin@sars.test')->firstOrFail());
        return redirect()->route('admin.requests.index');
    });
    Route::get('/dev-login-student', function () {
        Auth::login(\App\Models\User::where('email', 'student@sars.test')->firstOrFail());
        return redirect('/admin/requests');   // should show 403
    });
}