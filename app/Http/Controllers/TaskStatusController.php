<?php

namespace App\Http\Controllers;

use App\Models\TaskStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TaskStatusController extends Controller
{
    public function index(): View
    {
        $statuses = TaskStatus::all();

        return view('task_statuses.index', compact('statuses'));
    }

    public function create(): View
    {
        return view('task_statuses.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:task_statuses,name'],
        ], [
            'name.unique' => 'Статус с таким именем уже существует',
        ]);

        TaskStatus::create($validated);

        flash('Статус успешно создан')->success();

        return redirect()->route('task_statuses.index');
    }

    public function edit(TaskStatus $taskStatus): View
    {
        return view('task_statuses.edit', compact('taskStatus'));
    }

    public function update(Request $request, TaskStatus $taskStatus): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:task_statuses,name,'.$taskStatus->id],
        ], [
            'name.unique' => 'Статус с таким именем уже существует',
        ]);

        $taskStatus->update($validated);

        flash('Статус успешно изменён')->success();

        return redirect()->route('task_statuses.index');
    }

    public function destroy(TaskStatus $taskStatus): RedirectResponse
    {
        if ($taskStatus->tasks()->exists()) {
            flash('Не удалось удалить статус')->error();

            return redirect()->route('task_statuses.index');
        }

        $taskStatus->delete();

        flash('Статус успешно удалён')->error();

        return redirect()->route('task_statuses.index');
    }
}
