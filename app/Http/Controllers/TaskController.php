<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskStatus;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskController extends Controller
{
    public function index(): View
    {
        $tasks = Task::with(['status', 'author', 'assignee'])->get();

        return view('tasks.index', compact('tasks'));
    }

    public function create(): View
    {
        $statuses = TaskStatus::all();
        $users = User::all();

        return view('tasks.create', compact('statuses', 'users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status_id' => ['required', 'exists:task_statuses,id'],
            'assigned_to_id' => ['nullable', 'exists:users,id'],
        ]);

        $validated['created_by_id'] = auth()->id();

        Task::create($validated);

        flash('Задача успешно создана')->success();

        return redirect()->route('tasks.index');
    }

    public function show(Task $task): View
    {
        $task->load(['status', 'author', 'assignee']);

        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task): View
    {
        $statuses = TaskStatus::all();
        $users = User::all();

        return view('tasks.edit', compact('task', 'statuses', 'users'));
    }

    public function update(Request $request, Task $task): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status_id' => ['required', 'exists:task_statuses,id'],
            'assigned_to_id' => ['nullable', 'exists:users,id'],
        ]);

        $task->update($validated);

        flash('Задача успешно изменена')->success();

        return redirect()->route('tasks.index');
    }

    public function destroy(Task $task): RedirectResponse
    {
        if (auth()->id() !== $task->created_by_id) {
            flash('Не удалось удалить задачу')->error();

            return redirect()->route('tasks.index');
        }

        $task->delete();

        flash('Задача успешно удалена')->success();

        return redirect()->route('tasks.index');
    }
}
