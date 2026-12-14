<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Fill the categories table with UniBlog's 5 starting categories.
     */
    public function run(): void
    {
        $categories = ['Technology', 'Education', 'Programming', 'Career', 'University Life'];

        foreach ($categories as $name) {
            // Only creates the category if it doesn't exist yet,
            // so running the seeder twice never makes duplicates
            Category::firstOrCreate(['name' => $name]);
        }
    }
}
