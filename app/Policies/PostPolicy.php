<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

/**
 * The permission rules for posts.
 * Laravel finds this class automatically because it's called "PostPolicy".
 */
class PostPolicy
{
    /**
     * Only normal users can write posts.
     * The admin account is only for managing the site.
     * There's no $post here: we're asking about posts in general.
     */
    public function create(User $user): bool
    {
        return ! $user->isAdmin();
    }

    /**
     * Only the author can edit a post.
     */
    public function update(User $user, Post $post): bool
    {
        return $user->id === $post->user_id;
    }

    /**
     * The author OR an admin can delete a post
     * (admins remove inappropriate content).
     */
    public function delete(User $user, Post $post): bool
    {
        return $user->id === $post->user_id || $user->isAdmin();
    }
}
