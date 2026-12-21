<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

/**
 * Student self-registration (extra, not one of FR1-FR5).
 * Anyone who registers here becomes a STUDENT. Administrators are never created from this form.
 */
class RegisterController extends Controller
{
    public function showRegistrationForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('login'); // the login page sends signed-in users to their home page
        }

        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'     => ['required', 'string', 'max:255'],
            'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // The role is set here, never read from the request.
        $user = new User();
        $user->forceFill([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => $data['password'], // hashed by the User model cast
            'role'     => 'student',
        ])->save();

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('academic-review.index')->with('success', 'Your account has been created. Welcome!');
    }
}
