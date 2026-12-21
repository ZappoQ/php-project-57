<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">Изменение задачи</h1>

            <div class="bg-white shadow-sm sm:rounded-lg p-6 max-w-xl">
                <form method="POST" action="{{ route('tasks.update', $task) }}">
                    @csrf
                    @method('PUT')
                    <div class="mb-4">
                        <label for="name" class="block text-sm font-medium text-gray-700">Имя</label>
                        <input id="name" name="name" type="text" value="{{ old('name', $task->name) }}" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                        @error('name')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="description" class="block text-sm font-medium text-gray-700">Описание</label>
                        <textarea id="description" name="description" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $task->description) }}</textarea>
                        @error('description')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="status_id" class="block text-sm font-medium text-gray-700">Статус</label>
                        <select id="status_id" name="status_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" required>
                            @foreach ($statuses as $status)
                                <option value="{{ $status->id }}" @selected(old('status_id', $task->status_id) == $status->id)>
                                    {{ $status->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('status_id')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="assigned_to_id" class="block text-sm font-medium text-gray-700">Исполнитель</label>
                        <select id="assigned_to_id" name="assigned_to_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm">
                            <option value="">—</option>
                            @foreach ($users as $user)
                                <option value="{{ $user->id }}" @selected(old('assigned_to_id', $task->assigned_to_id) == $user->id)>
                                    {{ $user->name }}
                                </option>
                            @endforeach
                        </select>
                        @error('assigned_to_id')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mb-4 relative"
                         x-data="{ open: false, selected: {{ json_encode(array_map('intval', old('labels', $task->labels->pluck('id')->toArray()))) }}, labels: {{ json_encode($labels->pluck('name', 'id')) }} }">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Метки</label>
                        <button type="button" @click="open = !open"
                                class="w-full text-left border border-gray-300 rounded-md shadow-sm px-3 py-2 bg-white focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <span x-show="selected.length === 0">Выбрать метки</span>
                            <span x-show="selected.length > 0" x-text="selected.map(id => labels[id]).join(', ')"></span>
                            <span class="float-right">▾</span>
                        </button>
                        <div x-show="open" @click.away="open = false"
                             class="absolute z-50 mt-1 w-full bg-white border border-gray-300 rounded-md shadow-lg p-3 max-h-60 overflow-y-auto">
                            @foreach ($labels as $label)
                                <label class="flex items-center py-1">
                                    <input type="checkbox" name="labels[]" value="{{ $label->id }}"
                                           x-model.number="selected"
                                           class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                        @checked(in_array($label->id, old('labels', $task->labels->pluck('id')->toArray())))>
                                    <span class="ms-2 text-sm text-gray-700">{{ $label->name }}</span>
                                </label>
                            @endforeach
                        </div>
                        @error('labels')
                        <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Сохранить</button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
