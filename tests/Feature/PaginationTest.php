<?php

namespace Tests\Feature;

use App\Models\Label;
use App\Models\TaskStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_tasks_are_paginated_and_filter_is_kept_in_page_links(): void
    {
        $user = User::factory()->create();
        $status = TaskStatus::create(['name' => 'новый']);

        foreach (range(1, 16) as $number) {
            $user->createdTasks()->create(['name' => "Задача {$number}", 'status_id' => $status->id]);
        }

        $query = ['filter' => ['status_id' => $status->id]];

        $this->get(route('tasks.index', $query))
            ->assertSee('Задача 15')
            ->assertDontSee('Задача 16')
            ->assertSee('filter%5Bstatus_id%5D='.$status->id.'&amp;page=2', false);

        $this->get(route('tasks.index', $query + ['page' => 2]))
            ->assertSee('Задача 16')
            ->assertDontSee('Задача 15');
    }

    public function test_statuses_and_labels_are_paginated(): void
    {
        foreach (range(1, 16) as $number) {
            TaskStatus::create(['name' => "Статус {$number}"]);
            Label::create(['name' => "Метка {$number}"]);
        }

        $this->get(route('task_statuses.index'))->assertDontSee('Статус 16');
        $this->get(route('task_statuses.index', ['page' => 2]))->assertSee('Статус 16');
        $this->get(route('labels.index'))->assertDontSee('Метка 16');
        $this->get(route('labels.index', ['page' => 2]))->assertSee('Метка 16');
    }
}
