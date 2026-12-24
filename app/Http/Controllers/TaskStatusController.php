<?php

namespace App\Http\Controllers;

use App\Models\TaskStatus;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TaskStatusController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', TaskStatus::class);

        $statuses = TaskStatus::orderBy('id')->paginate(15);

        return view('task_statuses.index', compact('statuses'));
    }

    public function create(): View
    {
        Gate::authorize('create', TaskStatus::class);

        return view('task_statuses.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', TaskStatus::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:task_statuses,name'],
        ], [
            'name.unique' => __('flash.task_status.name_taken'),
        ]);

        TaskStatus::create($validated);

        flash(__('flash.task_status.created'))->success();

        return redirect()->route('task_statuses.index');
    }

    public function edit(TaskStatus $taskStatus): View
    {
        Gate::authorize('update', $taskStatus);

        return view('task_statuses.edit', compact('taskStatus'));
    }

    public function update(Request $request, TaskStatus $taskStatus): RedirectResponse
    {
        Gate::authorize('update', $taskStatus);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:task_statuses,name,'.$taskStatus->id],
        ], [
            'name.unique' => __('flash.task_status.name_taken'),
        ]);

        $taskStatus->update($validated);

        flash(__('flash.task_status.updated'))->success();

        return redirect()->route('task_statuses.index');
    }

    public function destroy(TaskStatus $taskStatus): RedirectResponse
    {
        Gate::authorize('delete', $taskStatus);

        if ($taskStatus->tasks()->exists()) {
            flash(__('flash.task_status.delete_failed'))->error();

            return redirect()->route('task_statuses.index');
        }

        $taskStatus->delete();

        flash(__('flash.task_status.deleted'))->success();

        return redirect()->route('task_statuses.index');
    }
}
