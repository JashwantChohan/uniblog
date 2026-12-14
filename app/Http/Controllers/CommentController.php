<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    // Save a new comment on a post, e.g. POST /posts/5/comments
    public function store(Request $request, Post $post)
    {
        // Uses CommentPolicy::create() (the admin can't comment)
        Gate::authorize('create', Comment::class);

        $validated = $request->validate(
            ['body' => ['required', 'string', 'max:1000']],
            [],
            ['body' => 'comment']   // "The comment field is required."
        );

        // post_id comes from the URL and user_id from the logged-in user,
        // never from the form, so nobody can fake them
        $comment = new Comment();
        $comment->body = $validated['body'];
        $comment->post_id = $post->id;
        $comment->user_id = $request->user()->id;
        $comment->save();

        // "#comments" makes the browser scroll straight down to the comments section,
        // where the new comment appears (that's the confirmation)
        return redirect()->to(route('posts.show', $post) . '#comments');
    }

    // Delete a comment (its author or an admin), e.g. DELETE /comments/12
    public function destroy(Comment $comment)
    {
        // Uses CommentPolicy::delete(). Anyone else gets "403 Forbidden".
        Gate::authorize('delete', $comment);

        $comment->delete();

        return redirect()->to(route('posts.show', $comment->post_id) . '#comments');
    }
}
