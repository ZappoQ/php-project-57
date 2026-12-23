<?php

namespace Tests\Feature;

use App\Models\TaskStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskStatusControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_page_is_accessible_for_guests(): void
    {
        $response = $this->get(route('task_statuses.index'));
        $response->assertOk();
    }

    public function test_guest_cannot_access_create_page(): void
    {
        $response = $this->get(route('task_statuses.create'));
        $response->assertForbidden();
    }

    public function test_authenticated_user_can_create_status(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('task_statuses.store'), [
            'name' => 'новый статус',
        ]);

        $response->assertRedirect(route('task_statuses.index'));
        $this->assertDatabaseHas('task_statuses', ['name' => 'новый статус']);
    }

    public function test_authenticated_user_can_update_status(): void
    {
        $user = User::factory()->create();
        $status = TaskStatus::create(['name' => 'старый статус']);

        $response = $this->actingAs($user)->put(route('task_statuses.update', $status), [
            'name' => 'обновлённый статус',
        ]);

        $response->assertRedirect(route('task_statuses.index'));
        $this->assertDatabaseHas('task_statuses', ['id' => $status->id, 'name' => 'обновлённый статус']);
    }

    public function test_edit_page_is_accessible_for_authenticated_user(): void
    {
        $user = User::factory()->create();
        $status = TaskStatus::create(['name' => 'новый']);

        $response = $this->actingAs($user)->get(route('task_statuses.edit', $status));
        $response->assertOk();
    }

    public function test_authenticated_user_can_delete_status(): void
    {
        $user = User::factory()->create();
        $status = TaskStatus::create(['name' => 'удаляемый статус']);

        $response = $this->actingAs($user)->delete(route('task_statuses.destroy', $status));

        $response->assertRedirect(route('task_statuses.index'));
        $this->assertDatabaseMissing('task_statuses', ['id' => $status->id]);
        $this->assertSame('success', session('flash_notification')->first()->level);
    }

    public function test_status_with_task_cannot_be_deleted(): void
    {
        $user = User::factory()->create();
        $status = TaskStatus::create(['name' => 'новый']);
        $user->createdTasks()->create([
            'name' => 'Задача',
            'status_id' => $status->id,
        ]);

        $response = $this->actingAs($user)->delete(route('task_statuses.destroy', $status));

        $response->assertRedirect(route('task_statuses.index'));
        $this->assertDatabaseHas('task_statuses', ['id' => $status->id]);
    }
}
