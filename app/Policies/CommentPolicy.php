<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;

/**
 * The permission rules for comments.
 * Laravel finds this class automatically because it's called "CommentPolicy".
 */
class CommentPolicy
{
    /**
     * Every logged-in user can comment, except the admin
     * (the admin account only manages the site).
     */
    public function create(User $user): bool
    {
        return ! $user->isAdmin();
    }

    /**
     * The comment's author OR an admin can delete a comment
     * (admins remove inappropriate content).
     */
    public function delete(User $user, Comment $comment): bool
    {
        return $user->id === $comment->user_id || $user->isAdmin();
    }
}
