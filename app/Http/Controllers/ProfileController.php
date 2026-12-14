<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    // Show a user's public profile, e.g. /users/2
    // Laravel finds the user from the {user} in the URL (route model binding)
    public function show(User $user)
    {
        // The admin account has no public profile (it only manages the site)
        if ($user->isAdmin()) {
            abort(404);
        }

        // This user's posts, newest first (with() avoids the N+1 problem)
        $posts = $user->posts()->with(['user', 'category'])->withCount('comments')->latest()->get();

        return view('profile.show', ['user' => $user, 'posts' => $posts]);
    }

    // Show the "Edit Profile" page for the logged-in user
    public function edit(Request $request)
    {
        return view('profile.edit', ['user' => $request->user()]);
    }

    // Save the new name, bio and (optional) profile picture
    public function update(Request $request)
    {
        // Always the logged-in user, so nobody can edit someone else's profile
        $user = $request->user();

        // 1. Check the form data
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:500'],
            'profile_picture' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        // 2. Update the name and bio
        $user->name = $validated['name'];
        $user->bio = $validated['bio'] ?? null;

        // 3. If a new picture was uploaded: delete the old file, store the new one
        if ($request->hasFile('profile_picture')) {
            if ($user->profile_picture) {
                Storage::disk('public')->delete($user->profile_picture);
            }

            // Saved in storage/app/public/avatars with a random, safe file name
            $user->profile_picture = $request->file('profile_picture')->store('avatars', 'public');
        }

        // 4. Save everything to the database
        $user->save();

        // Back to the Edit Profile page, which shows the success message (like the design).
        // This also works for the admin, who has no public profile.
        return redirect()->route('profile.edit')
            ->with('success', 'Your profile has been updated.');
    }

    // Change the logged-in user's password
    public function updatePassword(Request $request)
    {
        // 1. The current password must be correct, and the new one must be confirmed
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // 2. Save the new password (hashed, never as typed)
        $user = $request->user();
        $user->password = Hash::make($validated['password']);
        $user->save();

        return redirect()->route('profile.edit')
            ->with('success', 'Your password has been changed.');
    }
}
