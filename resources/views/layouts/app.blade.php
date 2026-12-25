<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield ('title', 'Laravel APP')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}" />
    @vite(['resources/js/app.js'])

    @stack ('styles')
</head>
<body>
    <header>
        <nav>
            <a href="/">Главная</a>
            <a href="/about">О нас</a>
            <a href="/contacts">Контакты</a>
            <a href="/articles">Статьи</a>
            @auth
                @can('create', \App\Models\Article::class)
                    <a href="{{ route('articles.create') }}">Создать новость</a>
                @endcan
                @can('moderate-comments')
                    <a href="{{ route('comments.moderation') }}">Модерация комментариев</a>
                @endcan
            @endauth
            @auth
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit">Выйти</button>
                </form>
            @else
                <a href="{{ route('login') }}">Войти</a>
                <a href="{{ route('register') }}">Регистрация</a>
            @endauth
        </nav>
    </header>
    <main>
        <div id="app"></div>
        @yield ('content')
    </main>
    <footer>
        <h2>Якунин Егор Андреевич 251-321</h2>
    </footer>
</body>
</html>
