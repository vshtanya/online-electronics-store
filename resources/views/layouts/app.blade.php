<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Магазин техники')</title>
    <script>try{if(localStorage.getItem('theme')==='dark')document.documentElement.classList.add('dark')}catch(e){}</script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @stack('styles')
</head>
<body>
    <header class="site-header">
        <div class="site-header-inner">
            <a href="/" class="brand">
                <span class="brand-logo">EN</span>
                <span class="brand-name">ENavar</span>
            </a>
            <nav class="site-nav">
                <a href="/">Главная</a>
                <a href="/catalog">Каталог</a>
                <a href="/pages/about" class="{{ request()->is('pages/about') ? 'active' : '' }}">О нас</a>
                <a href="/pages/gallery" class="{{ request()->is('pages/gallery') ? 'active' : '' }}">Галерея</a>
                <a href="/pages/contacts" class="{{ request()->is('pages/contacts') ? 'active' : '' }}">Контакты</a>
                <a href="/pages/feedback" class="{{ request()->is('pages/feedback') ? 'active' : '' }}">Обратная связь</a>
            </nav>
            <button type="button" class="theme-toggle" id="theme-toggle">Тема</button>
        </div>
    </header>

    <main class="site-main">
        @yield('content')
    </main>

    <footer class="site-footer">
        &copy; {{ date('Y') }} ENavar. Учебный проект
    </footer>

    <script>
        (function () {
            var btn = document.getElementById('theme-toggle');
            var root = document.documentElement;
            function label() { btn.textContent = root.classList.contains('dark') ? '☀️ Светлая' : '🌙 Тёмная'; }
            label();
            btn.addEventListener('click', function () {
                var dark = root.classList.toggle('dark');
                try { localStorage.setItem('theme', dark ? 'dark' : 'light'); } catch (e) {}
                label();
            });
        })();
    </script>
    @stack('scripts')
</body>
</html>