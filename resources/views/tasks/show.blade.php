<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">
                Просмотр задачи: {{ $task->name }}
            </h1>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 max-w-xl">
                <div class="mb-2">
                    <span class="font-semibold">Имя:</span> {{ $task->name }}
                </div>
                <div class="mb-2">
                    <span class="font-semibold">Статус:</span> {{ $task->status->name }}
                </div>
                <div class="mb-2">
                    <span class="font-semibold">Описание:</span> {{ $task->description }}
                </div>
                <div class="mb-2">
                    <span class="font-semibold">Автор:</span> {{ $task->author->name }}
                </div>
                <div class="mb-2">
                    <span class="font-semibold">Исполнитель:</span> {{ $task->assignee?->name ?? '' }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
