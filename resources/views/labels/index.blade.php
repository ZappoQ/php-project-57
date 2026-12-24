<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ __('views.label.index.title') }}</h1>

            @can('create', App\Models\Label::class)
                <div class="mb-4">
                    <a href="{{ route('labels.create') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                        {{ __('views.label.index.buttons.create') }}
                    </a>
                </div>
            @endcan

            <div class="bg-white overflow-x-auto shadow-sm sm:rounded-lg">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('views.common.fields.id') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('views.common.fields.name') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('views.common.fields.description') }}</th>
                        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('views.common.fields.created_at') }}</th>
                        @auth
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">{{ __('views.common.fields.actions') }}</th>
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
                                        @can('delete', $label)
                                            <a href="#" onclick="event.preventDefault(); if (confirm(@js(__('views.common.actions.confirm')))) { document.getElementById('delete-form-{{ $label->id }}').submit(); }" class="text-red-600 hover:text-red-800">{{ __('views.common.actions.delete') }}</a>
                                            <form id="delete-form-{{ $label->id }}" method="POST" action="{{ route('labels.destroy', $label) }}" class="hidden">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        @endcan
                                        @can('update', $label)
                                            <a href="{{ route('labels.edit', $label) }}" class="text-blue-600 hover:text-blue-800">{{ __('views.common.actions.edit') }}</a>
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
                {{ $labels->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
