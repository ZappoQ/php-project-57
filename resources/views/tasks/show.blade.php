<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">
                {{ __('views.task.show.title') }}: {{ $task->name }}
                @can('update', $task)
                    <a href="{{ route('tasks.edit', $task) }}" class="text-gray-400 hover:text-blue-600"
                       title="{{ __('views.common.actions.edit') }}" aria-label="{{ __('views.common.actions.edit') }}">⚙</a>
                @endcan
            </h1>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 max-w-xl">
                <div class="mb-2">
                    <span class="font-semibold">{{ __('views.common.fields.name') }}:</span> {{ $task->name }}
                </div>
                <div class="mb-2">
                    <span class="font-semibold">{{ __('views.task.fields.status') }}:</span> {{ $task->status->name }}
                </div>
                <div class="mb-2">
                    <span class="font-semibold">{{ __('views.common.fields.description') }}:</span> {{ $task->description }}
                </div>
                <div class="mb-2">
                    <span class="font-semibold">{{ __('views.task.fields.created_by') }}:</span> {{ $task->createdBy->name }}
                </div>
                <div class="mb-2">
                    <span class="font-semibold">{{ __('views.task.fields.assigned_to') }}:</span> {{ $task->assignedTo?->name }}
                </div>
                <div class="mb-2">
                    <span class="font-semibold">{{ __('views.task.fields.labels') }}:</span>
                    <div class="mt-2 flex flex-wrap gap-2">
                        @forelse ($task->labels as $label)
                            <span class="inline-flex items-center px-3 py-1 rounded-full bg-blue-100 text-blue-800 text-xs font-semibold">
                                <svg class="w-3.5 h-3.5 mr-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/>
                                    <line x1="7" y1="7" x2="7.01" y2="7"/>
                                </svg>
                                {{ $label->name }}
                            </span>
                        @empty
                            <span class="text-gray-500">—</span>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
