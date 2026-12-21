<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Менеджер задач</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-gray-100">
<nav class="bg-white border-b border-gray-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <a href="{{ route('tasks.index') }}" class="text-lg font-semibold text-gray-900">Менеджер задач</a>

            <div class="hidden sm:flex items-center gap-8">
                <a href="{{ route('tasks.index') }}" class="text-gray-700 hover:text-gray-900">Задачи</a>
                <a href="{{ route('task_statuses.index') }}" class="text-gray-700 hover:text-gray-900">Статусы</a>
                <a href="{{ route('labels.index') }}" class="text-gray-700 hover:text-gray-900">Метки</a>
            </div>

            <div class="hidden sm:flex items-center gap-3">
                @auth
                    <a href="#" onclick="event.preventDefault(); document.getElementById('logout-form-welcome').submit();" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Выход</a>
                    <form id="logout-form-welcome" method="POST" action="{{ route('logout') }}" class="hidden">
                        @csrf
                    </form>
                @else
                    <a href="{{ route('login') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Вход</a>
                    <a href="{{ route('register') }}" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">Регистрация</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main class="max-w-7xl mx-auto py-12 px-4 sm:px-6 lg:px-8">
    <h1 class="text-4xl font-bold text-gray-900">Привет от Хекслета!</h1>
    <p class="mt-4 text-lg text-gray-600">Это простой менеджер задач на Laravel</p>
    <button class="mt-6 px-4 py-2 border border-gray-300 rounded text-gray-700 bg-white hover:bg-gray-50">Нажми меня</button>
</main>
</body>
</html>
