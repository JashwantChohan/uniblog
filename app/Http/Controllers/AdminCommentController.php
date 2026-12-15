<?php

namespace App\Http\Controllers;

use App\Models\Comment;

/**
 * Admin only: list all comments and remove inappropriate ones.
 */
class AdminCommentController extends Controller
{
    // All comments, newest first, 20 per page
    public function index()
    {
        // with(): load each comment's author and post at once (avoids the N+1 problem)
        $comments = Comment::with(['user', 'post'])->latest()->paginate(20);

        return view('admin.comments.index', ['comments' => $comments]);
    }

    // Delete a comment
    public function destroy(Comment $comment)
    {
        $comment->delete();

        return back()->with('success', 'The comment was deleted.');
    }
}
