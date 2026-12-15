<?php

namespace App\Http\Controllers;

use App\Models\Post;

/**
 * Admin only: list and delete any post.
 * (The public PostController sends you to the home page after deleting;
 *  here we stay in the admin area.)
 */
class AdminPostController extends Controller
{
    // All posts, newest first, 15 per page
    public function index()
    {
        $posts = Post::with(['user', 'category'])
            ->withCount('comments')
            ->latest()
            ->paginate(15);

        return view('admin.posts.index', ['posts' => $posts]);
    }

    // Delete a post. Its comments are deleted too (cascadeOnDelete).
    public function destroy(Post $post)
    {
        $post->delete();

        // back(): return to the dashboard or the Posts page, wherever the admin clicked Delete
        return back()->with('success', 'The article "' . $post->title . '" was deleted.');
    }
}
