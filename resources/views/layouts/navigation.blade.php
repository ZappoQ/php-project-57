<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">
            <div class="flex items-center">
                <a href="{{ route('tasks.index') }}" class="text-lg font-semibold text-gray-800">
                    {{ __('views.app.name') }}
                </a>
            </div>

            <div class="hidden sm:flex sm:items-center sm:space-x-8">
                <x-nav-link :href="route('tasks.index')" :active="request()->routeIs('tasks.*')">
                    {{ __('views.nav.tasks') }}
                </x-nav-link>
                <x-nav-link :href="route('task_statuses.index')" :active="request()->routeIs('task_statuses.*')">
                    {{ __('views.nav.task_statuses') }}
                </x-nav-link>
                <x-nav-link :href="route('labels.index')" :active="request()->routeIs('labels.*')">
                    {{ __('views.nav.labels') }}
                </x-nav-link>
            </div>

            @auth
                <div class="hidden sm:flex sm:items-center sm:space-x-4">
                    <a href="{{ route('profile.edit') }}" title="{{ __('views.nav.profile') }}"
                        @class([
                            'max-w-40 truncate text-sm font-medium hover:text-blue-600',
                            'text-blue-600' => request()->routeIs('profile.*'),
                            'text-gray-600' => ! request()->routeIs('profile.*'),
                        ])>
                        {{ __('views.nav.profile') }}
                    </a>
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">{{ __('views.nav.logout') }}</a>
                    <form id="logout-form" method="POST" action="{{ route('logout') }}" class="hidden">
                        @csrf
                    </form>
                </div>
            @else
                <div class="hidden sm:flex sm:items-center sm:space-x-4">
                    <a href="{{ route('login') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">{{ __('views.nav.login') }}</a>
                    <a href="{{ route('register') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">{{ __('views.nav.register') }}</a>
                </div>
            @endauth

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('tasks.index')" :active="request()->routeIs('tasks.*')">
                {{ __('views.nav.tasks') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('task_statuses.index')" :active="request()->routeIs('task_statuses.*')">
                {{ __('views.nav.task_statuses') }}
            </x-responsive-nav-link>
            <x-responsive-nav-link :href="route('labels.index')" :active="request()->routeIs('labels.*')">
                {{ __('views.nav.labels') }}
            </x-responsive-nav-link>
        </div>

        @auth
            <div class="pt-4 pb-1 border-t border-gray-200">
                <div class="px-4">
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->email }}</div>
                </div>
                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')" :active="request()->routeIs('profile.*')">{{ __('views.nav.profile') }}</x-responsive-nav-link>
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form-mobile').submit();" class="block w-full ps-3 pe-4 py-2 border-l-4 border-transparent text-start text-base font-medium text-gray-600 hover:text-gray-800 hover:bg-gray-50 hover:border-gray-300 focus:outline-none focus:text-gray-800 focus:bg-gray-50 focus:border-gray-300 transition duration-150 ease-in-out">{{ __('views.nav.logout') }}</a>
                    <form id="logout-form-mobile" method="POST" action="{{ route('logout') }}" class="hidden">
                        @csrf
                    </form>
                </div>
            </div>
        @else
            <div class="pt-4 pb-1 border-t border-gray-200">
                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('login')">{{ __('views.nav.login') }}</x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('register')">{{ __('views.nav.register') }}</x-responsive-nav-link>
                </div>
            </div>
        @endauth
    </div>
</nav>
