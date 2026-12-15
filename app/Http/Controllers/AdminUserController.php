<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Storage;

/**
 * Admin only: list and delete user accounts.
 */
class AdminUserController extends Controller
{
    // All normal users, newest first, 15 per page
    public function index()
    {
        // The admin isn't listed. withCount() with two relationships gives
        // $user->posts_count AND $user->comments_count.
        $users = User::where('role', 'user')
            ->withCount(['posts', 'comments'])
            ->latest()
            ->paginate(15);

        return view('admin.users.index', ['users' => $users]);
    }

    // Delete a user account
    public function destroy(User $user)
    {
        // The admin account can never be deleted, even if someone sends this request by hand
        if ($user->isAdmin()) {
            abort(403);
        }

        // Delete their profile picture file (the database can't delete files for us)
        if ($user->profile_picture) {
            Storage::disk('public')->delete($user->profile_picture);
        }

        // Their posts and comments are deleted automatically by MySQL (cascadeOnDelete)
        $user->delete();

        // back(): return to the page the admin came from
        return back()->with('success', 'The user "' . $user->name . '" was deleted.');
    }
}
