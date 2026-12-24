<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ __('views.task.index.title') }}</h1>
            <div class="flex flex-wrap items-center gap-2 mb-4">
                <form method="GET" action="{{ route('tasks.index') }}" class="flex flex-wrap items-center gap-2">
                    <label for="filter_status_id" class="sr-only">{{ __('views.task.fields.status') }}</label>
                    <select id="filter_status_id" name="filter[status_id]" class="w-48 border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="">{{ __('views.task.fields.status') }}</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status->id }}" @selected(request('filter.status_id') == $status->id)>
                                {{ $status->name }}
                            </option>
                        @endforeach
                    </select>
                    <label for="filter_created_by_id" class="sr-only">{{ __('views.task.fields.created_by') }}</label>
                    <select id="filter_created_by_id" name="filter[created_by_id]" class="w-48 border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="">{{ __('views.task.fields.created_by') }}</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected(request('filter.created_by_id') == $user->id)>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                    <label for="filter_assigned_to_id" class="sr-only">{{ __('views.task.fields.assigned_to') }}</label>
                    <select id="filter_assigned_to_id" name="filter[assigned_to_id]" class="w-48 border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="">{{ __('views.task.fields.assigned_to') }}</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected(request('filter.assigned_to_id') == $user->id)>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                    <label for="filter_labels" class="sr-only">{{ __('views.task.fields.label') }}</label>
                    <select id="filter_labels" name="filter[labels]" class="w-48 border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="">{{ __('views.task.fields.label') }}</option>
                        @foreach ($labels as $label)
                            <option value="{{ $label->id }}" @selected(request('filter.labels') == $label->id)>
                                {{ $label->name }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm">
                        {{ __('views.task.index.buttons.apply') }}
                    </button>
                </form>
                @can('create', App\Models\Task::class)
                    <a href="{{ route('tasks.create') }}" class="ml-auto bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm">
                        {{ __('views.task.index.buttons.create') }}
                    </a>
                @endcan
            </div>
            <div class="bg-white overflow-x-auto shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('views.common.fields.id') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('views.task.fields.status') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('views.common.fields.name') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('views.task.fields.created_by') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('views.task.fields.assigned_to') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('views.common.fields.created_at') }}</th>
                        @auth
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('views.common.fields.actions') }}</th>
                        @endauth
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @foreach ($tasks as $task)
                        <tr>
                            <td class="px-6 py-4">{{ $task->id }}</td>
                            <td class="px-6 py-4">{{ $task->status->name }}</td>
                            <td class="px-6 py-4">
                                <a href="{{ route('tasks.show', $task) }}" class="text-blue-600 hover:text-blue-800">
                                    {{ $task->name }}
                                </a>
                            </td>
                            <td class="px-6 py-4">{{ $task->createdBy->name }}</td>
                            <td class="px-6 py-4">{{ $task->assignedTo?->name }}</td>
                            <td class="px-6 py-4">{{ $task->created_at?->format('d.m.Y') }}</td>
                            @auth
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center space-x-4">
                                        @can('update', $task)
                                            <a href="{{ route('tasks.edit', $task) }}" class="text-blue-600 hover:text-blue-800">{{ __('views.common.actions.edit') }}</a>
                                        @endcan
                                        @can('delete', $task)
                                            <a href="#" onclick="event.preventDefault(); if (confirm(@js(__('views.common.actions.confirm')))) { document.getElementById('delete-form-{{ $task->id }}').submit(); }" class="text-red-600 hover:text-red-800">{{ __('views.common.actions.delete') }}</a>
                                            <form id="delete-form-{{ $task->id }}" method="POST" action="{{ route('tasks.destroy', $task) }}" class="hidden">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            @endauth
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="mt-4">
                {{ $tasks->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
