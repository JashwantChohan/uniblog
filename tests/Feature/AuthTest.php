<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

/**
 * Registering, logging in and logging out.
 */
class AuthTest extends TestCase
{
    // Before EVERY test: build fresh, empty tables in the temporary SQLite database
    use RefreshDatabase;

    public function test_a_visitor_can_register(): void
    {
        // Act: send the registration form (nothing to arrange, the database starts empty)
        $response = $this->post('/register', [
            'name' => 'Test Student',
            'email' => 'test@uniblog.test',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        // Assert: sent to the home page and logged in
        $response->assertRedirect(route('home'));
        $this->assertAuthenticated();

        // The account was saved with the normal "user" role
        $user = User::where('email', 'test@uniblog.test')->first();
        $this->assertSame('user', $user->role);

        // The password is stored as a hash, never as plain text
        $this->assertNotSame('secret123', $user->password);
        $this->assertTrue(Hash::check('secret123', $user->password));
    }

    public function test_a_user_can_log_in(): void
    {
        // Arrange: a user whose password is "password" (set in UserFactory)
        $user = User::factory()->create();

        // Act
        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);

        // Assert
        $response->assertRedirect(route('home'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_a_wrong_password_does_not_log_in(): void
    {
        $user = User::factory()->create();

        $response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

        $response->assertSessionHasErrors('email');   // "The email or password is incorrect."
        $this->assertGuest();                          // still logged out
    }

    public function test_the_admin_goes_to_the_dashboard_after_logging_in(): void
    {
        $admin = User::factory()->admin()->create();

        $response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
    }

    public function test_a_guest_is_sent_to_the_login_page(): void
    {
        // A visitor who is not logged in tries to open "Write a New Article"
        $response = $this->get(route('posts.create'));

        $response->assertRedirect(route('login'));
    }

    public function test_a_user_can_log_out(): void
    {
        $user = User::factory()->create();

        // actingAs(): pretend this user is logged in for the request
        $response = $this->actingAs($user)->post(route('logout'));

        $response->assertRedirect(route('home'));
        $this->assertGuest();
    }
}
