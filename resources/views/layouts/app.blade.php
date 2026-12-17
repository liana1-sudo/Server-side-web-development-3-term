<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Учебный сайт')</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex flex-col min-h-screen font-sans">
    
    <header class="bg-indigo-900 text-white shadow-md">
        <nav class="container mx-auto px-6 py-4 flex justify-between items-center">
            <a href="{{ route('home') }}" class="text-xl font-bold hover:text-indigo-200 transition">Серверная веб-разработка</a>
            <div class="space-x-6 font-medium">
                <a href="{{ route('home') }}" class="hover:text-orange-400 transition">Главная</a>
                <a href="{{ route('about') }}" class="hover:text-orange-400 transition">О нас</a>
                <a href="{{ route('contacts') }}" class="hover:text-orange-400 transition">Контакты</a>
            </div>
        </nav>
    </header>

    <main class="container mx-auto px-6 py-10 flex-grow">
        @yield('content')
    </main>

    <footer class="bg-gray-800 text-gray-300 text-center py-4 border-t border-gray-700">
        <p class="text-sm">Выполнила: Кузнецова Лиана<span class="font-semibold text-white">Кузнецова Лиана Эдуардовна</span> | Группа: <span class="font-semibold text-white">251-321</span> | Московский Политех</p>
    </footer>

</body>
</html>
