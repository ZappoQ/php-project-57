<x-app-layout>
    <div class="py-8">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <h1 class="text-3xl font-bold text-gray-900 mb-4">{{ __('views.label.create.title') }}</h1>

            <div class="bg-white shadow-sm sm:rounded-lg p-6 max-w-xl">
                {{ html()->form('POST', route('labels.store'))->attribute('novalidate')->open() }}
                <div class="mb-4">
                    {{ html()->label(__('views.common.fields.name'), 'name')->class('block text-sm font-medium text-gray-700') }}
                    {{ html()->text('name', old('name'))->class('mt-1 block w-full border-gray-300 rounded-md shadow-sm') }}
                    @error('name')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="mb-4">
                    {{ html()->label(__('views.common.fields.description'), 'description')->class('block text-sm font-medium text-gray-700') }}
                    {{ html()->textarea('description', old('description'))->class('mt-1 block w-full border-gray-300 rounded-md shadow-sm') }}
                    @error('description')
                    <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{ html()->submit(__('views.label.create.buttons.store'))->class('bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded') }}
                {{ html()->form()->close() }}
            </div>
        </div>
    </div>
</x-app-layout>
