<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\TaskStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_page_is_accessible_for_guests(): void
    {
        $response = $this->get(route('tasks.index'));
        $response->assertOk();
    }

    public function test_guest_cannot_access_create_page(): void
    {
        $response = $this->get(route('tasks.create'));
        $response->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_create_task(): void
    {
        $user = User::factory()->create();
        $status = TaskStatus::create(['name' => 'новый']);

        $response = $this->actingAs($user)->post(route('tasks.store'), [
            'name' => 'Тестовая задача',
            'description' => 'Описание',
            'status_id' => $status->id,
            'assigned_to_id' => $user->id,
        ]);

        $response->assertRedirect(route('tasks.index'));
        $this->assertDatabaseHas('tasks', [
            'name' => 'Тестовая задача',
            'created_by_id' => $user->id,
        ]);
    }

    public function test_authenticated_user_can_update_task(): void
    {
        $user = User::factory()->create();
        $status = TaskStatus::create(['name' => 'новый']);
        $task = Task::create([
            'name' => 'Старая задача',
            'status_id' => $status->id,
            'created_by_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->put(route('tasks.update', $task), [
            'name' => 'Новая задача',
            'status_id' => $status->id,
        ]);

        $response->assertRedirect(route('tasks.index'));
        $this->assertDatabaseHas('tasks', ['id' => $task->id, 'name' => 'Новая задача']);
    }

    public function test_only_creator_can_delete_task(): void
    {
        $creator = User::factory()->create();
        $other = User::factory()->create();
        $status = TaskStatus::create(['name' => 'новый']);
        $task = Task::create([
            'name' => 'Задача',
            'status_id' => $status->id,
            'created_by_id' => $creator->id,
        ]);

        // Не создатель — не может удалить
        $response = $this->actingAs($other)->delete(route('tasks.destroy', $task));
        $response->assertRedirect(route('tasks.index'));
        $this->assertDatabaseHas('tasks', ['id' => $task->id]);

        // Создатель — может
        $response = $this->actingAs($creator)->delete(route('tasks.destroy', $task));
        $response->assertRedirect(route('tasks.index'));
        $this->assertDatabaseMissing('tasks', ['id' => $task->id]);
    }

    public function test_status_with_task_cannot_be_deleted(): void
    {
        $user = User::factory()->create();
        $status = TaskStatus::create(['name' => 'новый']);
        Task::create([
            'name' => 'Задача',
            'status_id' => $status->id,
            'created_by_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->delete(route('task_statuses.destroy', $status));
        $response->assertRedirect(route('task_statuses.index'));
        $this->assertDatabaseHas('task_statuses', ['id' => $status->id]);
    }

    public function test_show_page_is_accessible_for_guests(): void
    {
        $user = User::factory()->create();
        $status = TaskStatus::create(['name' => 'новый']);
        $task = Task::create([
            'name' => 'Задача',
            'status_id' => $status->id,
            'created_by_id' => $user->id,
        ]);

        $response = $this->get(route('tasks.show', $task));
        $response->assertOk();
        $response->assertSee('Задача');
    }

    public function test_edit_page_is_accessible_for_authenticated_user(): void
    {
        $user = User::factory()->create();
        $status = TaskStatus::create(['name' => 'новый']);
        $task = Task::create([
            'name' => 'Задача',
            'status_id' => $status->id,
            'created_by_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->get(route('tasks.edit', $task));
        $response->assertOk();
    }
}
