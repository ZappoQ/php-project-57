<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">Изменение задачи</h1>

            <div class="bg-white shadow-sm sm:rounded-lg p-6 max-w-xl">
                {{ html()->modelForm($task, 'PUT', route('tasks.update', $task))->open() }}
                <div class="mb-4">
                    {{ html()->label('Имя', 'name')->class('block text-sm font-medium text-gray-700') }}
                    {{ html()->text('name')->class('mt-1 block w-full border-gray-300 rounded-md shadow-sm')->required() }}
                    @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    {{ html()->label('Описание', 'description')->class('block text-sm font-medium text-gray-700') }}
                    {{ html()->textarea('description')->class('mt-1 block w-full border-gray-300 rounded-md shadow-sm') }}
                    @error('description')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    {{ html()->label('Статус', 'status_id')->class('block text-sm font-medium text-gray-700') }}
                    {{ html()->select('status_id', $statuses->pluck('name', 'id'), $task->status_id)->class('mt-1 block w-full border-gray-300 rounded-md shadow-sm')->required() }}
                    @error('status_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    {{ html()->label('Исполнитель', 'assigned_to_id')->class('block text-sm font-medium text-gray-700') }}
                    {{ html()->select('assigned_to_id', ['' => '—'] + $users->pluck('name', 'id')->toArray(), $task->assigned_to_id)->class('mt-1 block w-full border-gray-300 rounded-md shadow-sm') }}
                    @error('assigned_to_id')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4 relative"
                     x-data="{ open: false, selected: {{ json_encode(array_map('intval', old('labels', $task->labels->pluck('id')->toArray()))) }}, labels: {{ json_encode($labels->pluck('name', 'id')) }} }">
                    {{ html()->label('Метки')->class('block text-sm font-medium text-gray-700 mb-2') }}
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

                {{ html()->submit('Обновить')->class('bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded') }}
                {{ html()->form()->close() }}
            </div>
        </div>
    </div>
</x-app-layout>
