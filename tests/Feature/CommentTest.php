<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Writing and deleting comments, and who is allowed to do it (CommentPolicy).
 */
class CommentTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_user_can_comment_on_an_article(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();

        $response = $this->actingAs($user)->post(route('comments.store', $post), [
            'body' => 'Great article, thanks!',
        ]);

        // Back to the article, scrolled down to the comments
        $response->assertRedirect(route('posts.show', $post) . '#comments');

        // Saved on the right post, with the logged-in user as the author
        $this->assertDatabaseHas('comments', [
            'post_id' => $post->id,
            'user_id' => $user->id,
            'body' => 'Great article, thanks!',
        ]);
    }

    public function test_a_comment_cannot_be_empty(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create();

        $response = $this->actingAs($user)->post(route('comments.store', $post), [
            'body' => '',
        ]);

        $response->assertSessionHasErrors('body');    // "The comment field is required."
        $this->assertDatabaseCount('comments', 0);
    }

    public function test_the_admin_cannot_comment(): void
    {
        $admin = User::factory()->admin()->create();
        $post = Post::factory()->create();

        $response = $this->actingAs($admin)->post(route('comments.store', $post), [
            'body' => 'A comment from the admin',
        ]);

        $response->assertForbidden();
        $this->assertDatabaseCount('comments', 0);
    }

    public function test_the_author_of_a_comment_can_delete_it(): void
    {
        $comment = Comment::factory()->create();

        // $comment->user is the person who wrote it
        $response = $this->actingAs($comment->user)->delete(route('comments.destroy', $comment));

        $response->assertRedirect(route('posts.show', $comment->post_id) . '#comments');
        $this->assertModelMissing($comment);
    }

    public function test_the_admin_can_delete_any_comment(): void
    {
        $admin = User::factory()->admin()->create();
        $comment = Comment::factory()->create();       // written by someone else

        $this->actingAs($admin)->delete(route('comments.destroy', $comment));

        $this->assertModelMissing($comment);
    }

    public function test_another_user_cannot_delete_someone_elses_comment(): void
    {
        $comment = Comment::factory()->create();
        $otherUser = User::factory()->create();

        $response = $this->actingAs($otherUser)->delete(route('comments.destroy', $comment));

        $response->assertForbidden();
        $this->assertModelExists($comment);
    }
}
