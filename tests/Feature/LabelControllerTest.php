<?php

namespace Tests\Feature;

use App\Models\Label;
use App\Models\TaskStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LabelControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_page_is_accessible_for_guests(): void
    {
        $response = $this->get(route('labels.index'));
        $response->assertOk();
    }

    public function test_guest_cannot_access_create_page(): void
    {
        $response = $this->get(route('labels.create'));
        $response->assertForbidden();
    }

    public function test_authenticated_user_can_create_label(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('labels.store'), [
            'name' => 'срочно',
            'description' => 'Требует немедленного внимания',
        ]);

        $response->assertRedirect(route('labels.index'));
        $this->assertDatabaseHas('labels', ['name' => 'срочно']);
    }

    public function test_authenticated_user_can_update_label(): void
    {
        $user = User::factory()->create();
        $label = Label::create(['name' => 'старая']);

        $response = $this->actingAs($user)->put(route('labels.update', $label), [
            'name' => 'новая',
        ]);

        $response->assertRedirect(route('labels.index'));
        $this->assertDatabaseHas('labels', ['id' => $label->id, 'name' => 'новая']);
    }

    public function test_edit_page_is_accessible_for_authenticated_user(): void
    {
        $user = User::factory()->create();
        $label = Label::create(['name' => 'срочно']);

        $response = $this->actingAs($user)->get(route('labels.edit', $label));
        $response->assertOk();
    }

    public function test_authenticated_user_can_delete_label(): void
    {
        $user = User::factory()->create();
        $label = Label::create(['name' => 'удаляемая']);

        $response = $this->actingAs($user)->delete(route('labels.destroy', $label));

        $response->assertRedirect(route('labels.index'));
        $this->assertDatabaseMissing('labels', ['id' => $label->id]);
        $this->assertSame('success', session('flash_notification')->first()->level);
    }

    public function test_label_used_in_task_cannot_be_deleted(): void
    {
        $user = User::factory()->create();
        $status = TaskStatus::create(['name' => 'новый']);
        $label = Label::create(['name' => 'документация']);
        $task = $user->createdTasks()->create([
            'name' => 'Задача',
            'status_id' => $status->id,
        ]);
        $task->labels()->attach($label);

        $response = $this->actingAs($user)->delete(route('labels.destroy', $label));

        $response->assertRedirect(route('labels.index'));
        $this->assertDatabaseHas('labels', ['id' => $label->id]);
    }
}
