<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Comment;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * The admin area: who can open it, categories, deleting users, and the admin's own account.
 */
class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_admin_can_open_the_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
    }

    public function test_a_normal_user_cannot_open_the_dashboard(): void
    {
        $user = User::factory()->create();

        // Stopped by the "admin" middleware (EnsureUserIsAdmin)
        $this->actingAs($user)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_a_category_with_articles_cannot_be_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();
        Post::factory()->create(['category_id' => $category->id]);

        $response = $this->actingAs($admin)->delete(route('admin.categories.destroy', $category));

        $response->assertSessionHas('error');      // the red "Only empty categories..." message
        $this->assertModelExists($category);
    }

    public function test_an_empty_category_can_be_deleted(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        $response = $this->actingAs($admin)->delete(route('admin.categories.destroy', $category));

        $response->assertRedirect(route('admin.categories.index'));
        $this->assertModelMissing($category);
    }

    public function test_the_admin_account_cannot_be_deleted(): void
    {
        $admin = User::factory()->admin()->create();

        // Even if the admin sends the delete request for their own account by hand
        $response = $this->actingAs($admin)->delete(route('admin.users.destroy', $admin));

        $response->assertForbidden();
        $this->assertModelExists($admin);
    }

    public function test_deleting_a_user_also_deletes_their_articles_and_comments(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);
        $comment = Comment::factory()->create(['user_id' => $user->id]);

        $this->actingAs($admin)->delete(route('admin.users.destroy', $user));

        $this->assertModelMissing($user);
        $this->assertModelMissing($post);          // cascadeOnDelete() on posts.user_id
        $this->assertModelMissing($comment);       // cascadeOnDelete() on comments.user_id
    }

    public function test_only_normal_users_have_a_public_profile(): void
    {
        $admin = User::factory()->admin()->create();
        $user = User::factory()->create();

        $this->get(route('profile.show', $user))->assertOk();
        $this->get(route('profile.show', $admin))->assertNotFound();   // the admin has none
    }
}
