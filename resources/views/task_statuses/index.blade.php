<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Статусы') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @include('flash::message')

            @auth
                <div class="mb-4">
                    <a href="{{ route('task_statuses.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                        Создать статус
                    </a>
                </div>
            @endauth

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Имя</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Дата создания</th>
                        @auth
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Действия</th>
                        @endauth
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @foreach ($statuses as $status)
                        <tr>
                            <td class="px-6 py-4">{{ $status->id }}</td>
                            <td class="px-6 py-4">{{ $status->name }}</td>
                            <td class="px-6 py-4">{{ $status->created_at?->format('d.m.Y') }}</td>
                            @auth
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center space-x-4">
                                        <form method="POST" action="{{ route('task_statuses.destroy', $status) }}" onsubmit="return confirm('Вы уверены?');" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-600 hover:text-red-800">Удалить</button>
                                        </form>
                                        <a href="{{ route('task_statuses.edit', $status) }}" class="text-blue-600 hover:text-blue-800">Изменить</a>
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
