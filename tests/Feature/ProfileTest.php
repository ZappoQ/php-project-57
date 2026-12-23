<?php

namespace Tests\Feature;

use App\Models\TaskStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->get('/profile');

        $response->assertOk();
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $user->refresh();

        $this->assertSame('Test User', $user->name);
        $this->assertSame('test@example.com', $user->email);
        $this->assertNull($user->email_verified_at);
    }

    public function test_email_verification_status_is_unchanged_when_the_email_address_is_unchanged(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->patch('/profile', [
                'name' => 'Test User',
                'email' => $user->email,
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/profile');

        $this->assertNotNull($user->refresh()->email_verified_at);
    }

    public function test_user_can_delete_their_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->delete('/profile', [
                'password' => 'password',
            ]);

        $response
            ->assertSessionHasNoErrors()
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }

    public function test_correct_password_must_be_provided_to_delete_account(): void
    {
        $user = User::factory()->create();

        $response = $this
            ->actingAs($user)
            ->from('/profile')
            ->delete('/profile', [
                'password' => 'wrong-password',
            ]);

        $response
            ->assertSessionHasErrorsIn('userDeletion', 'password')
            ->assertRedirect('/profile');

        $this->assertNotNull($user->fresh());
    }

    public function test_author_of_tasks_cannot_delete_their_account(): void
    {
        $author = User::factory()->create();
        $assignee = User::factory()->create();
        $status = TaskStatus::create(['name' => 'новый']);
        $task = $author->createdTasks()->create([
            'name' => 'Задача',
            'status_id' => $status->id,
            'assigned_to_id' => $assignee->id,
        ]);

        $response = $this->actingAs($author)->delete('/profile', ['password' => 'password']);

        $response->assertRedirect('/profile');
        $this->assertAuthenticatedAs($author);
        $this->assertNotNull($author->fresh());
        $this->assertNotNull($task->fresh());
    }

    public function test_tasks_are_kept_when_assignee_deletes_their_account(): void
    {
        $author = User::factory()->create();
        $assignee = User::factory()->create();
        $status = TaskStatus::create(['name' => 'новый']);
        $task = $author->createdTasks()->create([
            'name' => 'Задача',
            'status_id' => $status->id,
            'assigned_to_id' => $assignee->id,
        ]);

        $this->actingAs($assignee)->delete('/profile', ['password' => 'password']);

        $this->assertNull($assignee->fresh());
        $this->assertNotNull($task->fresh());
        $this->assertNull($task->fresh()->assigned_to_id);
    }

    public function test_menu_contains_profile_link_for_authenticated_user_only(): void
    {
        $this->get('/')->assertDontSee(route('profile.edit'));

        $this->actingAs(User::factory()->create())
            ->get('/')
            ->assertSee(route('profile.edit'));
    }
}
