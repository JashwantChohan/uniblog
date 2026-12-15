<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Writing, editing and deleting articles, and who is allowed to do it (PostPolicy).
 */
class PostTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_publish_an_article(): void
    {
        // Arrange
        $user = User::factory()->create();
        $category = Category::factory()->create();

        // Act: send the "Write a New Article" form
        $response = $this->actingAs($user)->post(route('posts.store'), [
            'title' => 'My first article',
            'category_id' => $category->id,
            'body' => 'This is the content of my very first article.',
        ]);

        // Assert: the post is saved, with the logged-in user as its author
        $this->assertDatabaseHas('posts', [
            'title' => 'My first article',
            'user_id' => $user->id,
        ]);

        // ...and we are sent to the new article's page
        $response->assertRedirect(route('posts.show', Post::first()));
    }

    public function test_an_article_needs_a_title_a_category_and_content(): void
    {
        $user = User::factory()->create();

        // Send the form with every field empty
        $response = $this->actingAs($user)->post(route('posts.store'), []);

        $response->assertSessionHasErrors(['title', 'category_id', 'body']);
        $this->assertDatabaseCount('posts', 0);   // nothing was saved
    }

    public function test_the_author_can_edit_their_article(): void
    {
        $author = User::factory()->create();

        // The array replaces the factory's fake value: this post belongs to $author
        $post = Post::factory()->create(['user_id' => $author->id]);

        $response = $this->actingAs($author)->put(route('posts.update', $post), [
            'title' => 'A better title',
            'category_id' => $post->category_id,
            'body' => $post->body,
        ]);

        $response->assertRedirect(route('posts.show', $post));

        // fresh() reloads the post from the database, so we see the saved title
        $this->assertSame('A better title', $post->fresh()->title);
    }

    public function test_another_user_cannot_edit_someone_elses_article(): void
    {
        $post = Post::factory()->create();          // written by a new, different user
        $otherUser = User::factory()->create();

        // Opening the edit page is blocked...
        $this->actingAs($otherUser)->get(route('posts.edit', $post))->assertForbidden();

        // ...and so is sending the form by hand
        $this->actingAs($otherUser)->put(route('posts.update', $post), [
            'title' => 'Hacked title',
            'category_id' => $post->category_id,
            'body' => $post->body,
        ])->assertForbidden();

        $this->assertNotSame('Hacked title', $post->fresh()->title);
    }

    public function test_an_admin_cannot_write_articles(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        // The "Write a New Article" page is blocked...
        $this->actingAs($admin)->get(route('posts.create'))->assertForbidden();

        // ...and so is sending the form by hand
        $this->actingAs($admin)->post(route('posts.store'), [
            'title' => 'An article by the admin',
            'category_id' => $category->id,
            'body' => 'The admin account only manages the site.',
        ])->assertForbidden();

        $this->assertDatabaseCount('posts', 0);
    }

    public function test_the_admin_can_delete_any_article(): void
    {
        $admin = User::factory()->admin()->create();
        $post = Post::factory()->create();          // written by someone else

        $response = $this->actingAs($admin)->delete(route('posts.destroy', $post));

        $response->assertRedirect(route('home'));
        $this->assertModelMissing($post);           // gone from the database
    }

    public function test_another_user_cannot_delete_someone_elses_article(): void
    {
        $post = Post::factory()->create();
        $otherUser = User::factory()->create();

        $response = $this->actingAs($otherUser)->delete(route('posts.destroy', $post));

        $response->assertForbidden();
        $this->assertModelExists($post);            // still there
    }

    public function test_deleting_an_article_also_deletes_its_comments(): void
    {
        $post = Post::factory()->create();
        $comment = Comment::factory()->create(['post_id' => $post->id]);

        // $post->user is the author (the user() relationship in Post.php)
        $this->actingAs($post->user)->delete(route('posts.destroy', $post));

        $this->assertModelMissing($post);
        $this->assertModelMissing($comment);        // removed by cascadeOnDelete() in the migration
    }
}
