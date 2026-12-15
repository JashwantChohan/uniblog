<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * A "recipe" for making fake categories, for testing.
 *
 * @extends Factory<Category>
 */
class CategoryFactory extends Factory
{
    /**
     * The fake values for one category.
     */
    public function definition(): array
    {
        return [
            // unique(): never the same word twice, because category names must be unique
            'name' => ucfirst(fake()->unique()->word()),
        ];
    }
}
