<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;

class AdminController extends Controller
{
    // The admin dashboard (only admins get here, thanks to the "admin" middleware)
    public function index()
    {
        return view('admin.dashboard', [
            // count() asks MySQL to count the rows (SELECT COUNT(*)) without loading them
            'totalUsers' => User::where('role', 'user')->count(),   // the admin isn't counted
            'totalPosts' => Post::count(),
            'totalComments' => Comment::count(),
            'totalCategories' => Category::count(),

            // The 5 newest posts. take(5) means "only the first 5".
            'recentPosts' => Post::with(['user', 'category'])->withCount('comments')->latest()->take(5)->get(),
        ]);
    }
}
