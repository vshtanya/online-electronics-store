<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Магазин техники')</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body>
    <header class="site-header">
        <a href="/">Магазин техники</a>
        <nav>
            <a href="/catalog">Каталог</a>
            <a href="/pages/about">О нас</a>
            <a href="/pages/contacts">Контакты</a>
            <a href="/pages/feedback">Обратная связь</a>
        </nav>
    </header>

    <main class="site-main">
        @yield('content')
    </main>

    <footer class="site-footer">
        &copy; {{ date('Y') }} Магазин техники
    </footer>

    @stack('scripts')
</body>
</html>