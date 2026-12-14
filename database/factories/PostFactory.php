<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * A "recipe" for making fake posts with random text, for testing.
 *
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * The fake values for one post.
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'category_id' => Category::inRandomOrder()->value('id'),
            'title' => rtrim(fake()->sentence(6), '.'),
            'body' => fake()->paragraphs(5, true),
            'created_at' => fake()->dateTimeBetween('-2 months'),
        ];
    }
}
