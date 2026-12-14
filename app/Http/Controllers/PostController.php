<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class PostController extends Controller
{
    // Home page: the newest posts, 9 per page
    public function index()
    {
        // with() loads all authors and categories at once (avoids the N+1 problem)
        // withCount('comments') adds $post->comments_count for the card
        $posts = Post::with(['user', 'category'])->withCount('comments')->latest()->paginate(9);

        return view('home', ['posts' => $posts]);
    }

    // Show the "Write a New Article" form (not for admins)
    public function create()
    {
        // Uses PostPolicy::create(). Post::class means "posts in general".
        Gate::authorize('create', Post::class);

        return view('posts.create', [
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    // Save a new post written by the logged-in user
    public function store(Request $request)
    {
        // Check again here: someone could send the form without opening the page
        Gate::authorize('create', Post::class);

        $validated = $this->validatePost($request);

        // Creating through the relationship fills in user_id automatically
        $post = $request->user()->posts()->create($validated);

        return redirect()->route('posts.show', $post)
            ->with('success', 'Your article has been published.');
    }

    // Show one post, e.g. /posts/5
    public function show(Post $post)
    {
        // Load the comments AND each comment's author in 2 queries (avoids the N+1 problem).
        // The dot means: the comments, and for each comment its user.
        $post->load('comments.user');

        return view('posts.show', ['post' => $post]);
    }

    // Show the edit form (only for the author)
    public function edit(Post $post)
    {
        // Uses PostPolicy::update(). Anyone else gets "403 Forbidden".
        Gate::authorize('update', $post);

        return view('posts.edit', [
            'post' => $post,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    // Save the changes (only for the author)
    public function update(Request $request, Post $post)
    {
        Gate::authorize('update', $post);

        $post->update($this->validatePost($request));

        return redirect()->route('posts.show', $post)
            ->with('success', 'Your article has been updated.');
    }

    // Delete a post (the author or an admin)
    public function destroy(Post $post)
    {
        // Uses PostPolicy::delete()
        Gate::authorize('delete', $post);

        $post->delete();

        return redirect()->route('home')
            ->with('success', 'The article has been deleted.');
    }

    // The same rules are used when creating AND when editing a post
    private function validatePost(Request $request): array
    {
        return $request->validate(
            [
                'title' => ['required', 'string', 'max:255'],
                'category_id' => ['required', 'exists:categories,id'],
                'body' => ['required', 'string', 'min:20'],
            ],
            [],
            // Friendlier field names in error messages ("category" instead of "category id")
            ['category_id' => 'category', 'body' => 'content']
        );
    }
}
