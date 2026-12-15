<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The search box (title) and the category filter on the home page.
 */
class SearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_search_finds_articles_by_title(): void
    {
        Post::factory()->create(['title' => 'Learning Git step by step']);
        Post::factory()->create(['title' => 'My first semester at university']);

        // route('home', [...]) builds the URL with a query string: /?search=git
        $response = $this->get(route('home', ['search' => 'git']));

        $response->assertOk();
        $response->assertSee('1 article found');
        $response->assertSee('Learning Git step by step');
        $response->assertDontSee('My first semester at university');
    }

    public function test_the_category_filter_shows_only_that_category(): void
    {
        $programming = Category::factory()->create(['name' => 'Programming']);
        $career = Category::factory()->create(['name' => 'Career']);
        Post::factory()->create(['title' => 'Intro to PHP', 'category_id' => $programming->id]);
        Post::factory()->create(['title' => 'Writing a good CV', 'category_id' => $career->id]);

        $response = $this->get(route('home', ['category' => $programming->id]));

        $response->assertSee('Intro to PHP');
        $response->assertDontSee('Writing a good CV');
    }

    public function test_sql_injection_in_the_search_box_finds_nothing(): void
    {
        Post::factory()->create(['title' => 'Intro to PHP']);
        Post::factory()->create(['title' => 'Writing a good CV']);

        // The classic attack: try to make the WHERE condition always true
        $response = $this->get(route('home', ['search' => "' OR 1=1 --"]));

        // It is only searched for as normal text, so nothing matches
        $response->assertOk();
        $response->assertSee('0 articles found');
        $response->assertDontSee('Intro to PHP');
        $response->assertDontSee('Writing a good CV');
    }

    public function test_sql_injection_in_the_category_filter_does_not_show_all_articles(): void
    {
        $programming = Category::factory()->create(['name' => 'Programming']);
        $career = Category::factory()->create(['name' => 'Career']);
        Post::factory()->create(['title' => 'Intro to PHP', 'category_id' => $programming->id]);
        Post::factory()->create(['title' => 'Writing a good CV', 'category_id' => $career->id]);

        // The URL you tried by hand, e.g. /?category=2' OR 1=1 --
        $response = $this->get(route('home', ['category' => $career->id . "' OR 1=1 --"]));

        // integer() turned it into just the number, so only the Career article is shown
        $response->assertOk();
        $response->assertSee('Writing a good CV');
        $response->assertDontSee('Intro to PHP');
    }
}
