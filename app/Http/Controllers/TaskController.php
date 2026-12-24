<?php

namespace App\Http\Controllers;

use App\Models\Label;
use App\Models\Task;
use App\Models\TaskStatus;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Spatie\QueryBuilder\AllowedFilter;
use Spatie\QueryBuilder\QueryBuilder;

class TaskController extends Controller
{
    public function index(Request $request): View
    {
        Gate::authorize('viewAny', Task::class);

        $tasks = QueryBuilder::for(Task::class)
            ->with(['status', 'createdBy', 'assignedTo', 'labels'])
            ->allowedFilters(
                AllowedFilter::exact('status_id'),
                AllowedFilter::exact('created_by_id'),
                AllowedFilter::exact('assigned_to_id'),
                AllowedFilter::exact('labels', 'labels.id')
            )
            ->orderBy('id')
            ->paginate(15)
            ->withQueryString();

        $statuses = TaskStatus::all();
        $users = User::all();
        $labels = Label::all();

        return view('tasks.index', compact('tasks', 'statuses', 'users', 'labels'));
    }

    public function create(): View
    {
        Gate::authorize('create', Task::class);

        $statuses = TaskStatus::all();
        $users = User::all();
        $labels = Label::all();

        return view('tasks.create', compact('statuses', 'users', 'labels'));
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Task::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status_id' => ['required', 'exists:task_statuses,id'],
            'assigned_to_id' => ['nullable', 'exists:users,id'],
            'labels' => ['nullable', 'array'],
            'labels.*' => ['exists:labels,id'],
        ]);

        $task = $request->user()->createdTasks()->create($validated);

        if (! empty($validated['labels'])) {
            $task->labels()->sync($validated['labels']);
        }

        flash(__('flash.task.created'))->success();

        return redirect()->route('tasks.index');
    }

    public function show(Task $task): View
    {
        Gate::authorize('view', $task);

        $task->load(['status', 'createdBy', 'assignedTo', 'labels']);

        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task): View
    {
        Gate::authorize('update', $task);

        $statuses = TaskStatus::all();
        $users = User::all();
        $labels = Label::all();
        $task->load('labels');

        return view('tasks.edit', compact('task', 'statuses', 'users', 'labels'));
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        Gate::authorize('update', $task);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status_id' => ['required', 'exists:task_statuses,id'],
            'assigned_to_id' => ['nullable', 'exists:users,id'],
            'labels' => ['nullable', 'array'],
            'labels.*' => ['exists:labels,id'],
        ]);

        $task->update($validated);
        $task->labels()->sync($validated['labels'] ?? []);

        flash(__('flash.task.updated'))->success();

        return redirect()->route('tasks.index');
    }

    public function destroy(Task $task): RedirectResponse
    {
        Gate::authorize('delete', $task);

        $task->delete();

        flash(__('flash.task.deleted'))->success();

        return redirect()->route('tasks.index');
    }
}
