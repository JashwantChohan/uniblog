<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class RegisterController extends Controller
{
    // Show the registration form
    public function create()
    {
        return view('auth.register');
    }

    // Save the new user from the registration form
    public function store(Request $request)
    {
        // 1. Check the form data. If anything is wrong, Laravel sends the
        //    user back to the form with error messages automatically.
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // 2. Save the user in the users table, with a hashed password
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
        ]);

        // 3. Log the new user in straight away
        Auth::login($user);

        // 4. Go to the homepage with a success message
        return redirect()->route('home')
            ->with('success', 'Your account has been created. Welcome to UniBlog!');
    }
}
