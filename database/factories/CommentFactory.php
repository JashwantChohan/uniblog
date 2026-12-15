<?php

namespace Database\Factories;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * A "recipe" for making fake comments, for testing.
 *
 * @extends Factory<Comment>
 */
class CommentFactory extends Factory
{
    /**
     * The fake values for one comment.
     */
    public function definition(): array
    {
        return [
            // Like in PostFactory: if the test doesn't give a post or user, make new ones
            'post_id' => Post::factory(),
            'user_id' => User::factory(),
            'body' => fake()->sentence(),
        ];
    }
}
