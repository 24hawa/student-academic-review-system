<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\View\View;

/**
 * FR1: users log in to and log out of the system.
 */
class AuthController extends Controller
{
    public function showLoginForm(): View|RedirectResponse
    {
        // Already signed in: go to the right home page instead of showing the form again.
        if (Auth::check()) {
            return redirect($this->homeFor(Auth::user()));
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['email' => 'The email or password is incorrect.'])
                ->onlyInput('email');
        }

        $request->session()->regenerate();

        return redirect()->intended($this->homeFor(Auth::user()));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('status', 'You have been logged out.');
    }

    /**
     * Where each role lands after login.
     * Students go to their FR2 request list, administrators to the FR5 page.
     */
    private function homeFor($user): string
    {
        if ($user->role === 'administrator' && Route::has('admin.requests.index')) {
            return route('admin.requests.index');
        }

        if ($user->role === 'student' && Route::has('academic-review.index')) {
            return route('academic-review.index');
        }

        return route('home');
    }
}
