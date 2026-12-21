<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">Метки</h1>

            @auth
                <div class="mb-4">
                    <a href="{{ route('labels.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                        Создать метку
                    </a>
                </div>
            @endauth

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">ID</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Имя</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Описание</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Дата создания</th>
                        @auth
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Действия</th>
                        @endauth
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @foreach ($labels as $label)
                        <tr>
                            <td class="px-6 py-4">{{ $label->id }}</td>
                            <td class="px-6 py-4">{{ $label->name }}</td>
                            <td class="px-6 py-4">{{ $label->description }}</td>
                            <td class="px-6 py-4">{{ $label->created_at?->format('d.m.Y') }}</td>
                            @auth
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center space-x-4">
                                        <a href="#" onclick="event.preventDefault(); if (confirm('Вы уверены?')) { document.getElementById('delete-form-{{ $label->id }}').submit(); }" class="text-red-600 hover:text-red-800">Удалить</a>
                                        <form id="delete-form-{{ $label->id }}" method="POST" action="{{ route('labels.destroy', $label) }}" class="hidden">
                                            @csrf
                                            @method('DELETE')
                                        </form>
                                        <a href="{{ route('labels.edit', $label) }}" class="text-blue-600 hover:text-blue-800">Изменить</a>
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
