<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // Show the login form
    public function create()
    {
        return view('auth.login');
    }

    // Check the email and password, then log the user in
    public function store(Request $request)
    {
        // 1. Both fields must be filled in
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        // 2. Try to log in: Laravel finds the user by email and
        //    compares the password with the stored hash
        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            // 3. Give the user a fresh session ID (security)
            $request->session()->regenerate();

            $welcome = 'Welcome back, ' . Auth::user()->name . '!';

            // 4. Admins go straight to their dashboard
            if (Auth::user()->isAdmin()) {
                return redirect()->route('admin.dashboard')->with('success', $welcome);
            }

            // intended(): go back to the page they wanted before being sent to login
            // (e.g. "Write a New Article"), or to the homepage if there was none
            return redirect()->intended(route('home'))->with('success', $welcome);
        }

        // 5. Wrong email or password: go back to the form with one general error
        return back()
            ->withErrors(['email' => 'The email or password is incorrect.'])
            ->onlyInput('email');
    }

    // Log the user out
    public function destroy(Request $request)
    {
        Auth::logout();

        // Delete the old session data and create a new CSRF token
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'You have been logged out.');
    }
}
