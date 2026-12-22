<x-app-layout>
    <div class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
        <h1 class="text-4xl font-bold text-gray-900">{{ __('views.welcome.title') }}</h1>
        <p class="mt-4 text-lg text-gray-600">{{ __('views.welcome.subtitle') }}</p>
        <a href="{{ route('tasks.index') }}" class="inline-block mt-6 bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
            {{ __('views.welcome.button') }}
        </a>
    </div>
</x-app-layout>
