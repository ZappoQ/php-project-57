<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">Задачи</h1>
            <div class="flex flex-wrap items-center gap-2 mb-4">
                <form method="GET" action="{{ route('tasks.index') }}" class="flex flex-wrap items-center gap-2">
                    <label for="filter_status_id" class="sr-only">Статус</label>
                    <select id="filter_status_id" name="filter[status_id]" class="w-48 border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="">Статус</option>
                        @foreach ($statuses as $status)
                            <option value="{{ $status->id }}" @selected(request('filter.status_id') == $status->id)>
                                {{ $status->name }}
                            </option>
                        @endforeach
                    </select>
                    <label for="filter_created_by_id" class="sr-only">Автор</label>
                    <select id="filter_created_by_id" name="filter[created_by_id]" class="w-48 border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="">Автор</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected(request('filter.created_by_id') == $user->id)>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                    <label for="filter_assigned_to_id" class="sr-only">Исполнитель</label>
                    <select id="filter_assigned_to_id" name="filter[assigned_to_id]" class="w-48 border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="">Исполнитель</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected(request('filter.assigned_to_id') == $user->id)>
                                {{ $user->name }}
                            </option>
                        @endforeach
                    </select>
                    <label for="filter_labels" class="sr-only">Метка</label>
                    <select id="filter_labels" name="filter[labels]" class="w-48 border-gray-300 rounded-md shadow-sm text-sm">
                        <option value="">Метка</option>
                        @foreach ($labels as $label)
                            <option value="{{ $label->id }}" @selected(request('filter.labels') == $label->id)>
                                {{ $label->name }}
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm">
                        Применить
                    </button>
                </form>
                @auth
                    <a href="{{ route('tasks.create') }}" class="ml-auto bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded text-sm">
                        Создать задачу
                    </a>
                @endauth
            </div>
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Статус</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Имя</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Автор</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Исполнитель</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Дата создания</th>
                        @auth
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Действия</th>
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
                            <td class="px-6 py-4">{{ $task->author->name }}</td>
                            <td class="px-6 py-4">{{ $task->assignee?->name ?? '' }}</td>
                            <td class="px-6 py-4">{{ $task->created_at?->format('d.m.Y') }}</td>
                            @auth
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center space-x-4">
                                        <a href="{{ route('tasks.edit', $task) }}" class="text-blue-600 hover:text-blue-800">Изменить</a>
                                        @if (auth()->id() === $task->created_by_id)
                                            <a href="#" onclick="event.preventDefault(); if (confirm('Вы уверены?')) { document.getElementById('delete-form-{{ $task->id }}').submit(); }" class="text-red-600 hover:text-red-800">Удалить</a>
                                            <form id="delete-form-{{ $task->id }}" method="POST" action="{{ route('tasks.destroy', $task) }}" class="hidden">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            @endauth
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
