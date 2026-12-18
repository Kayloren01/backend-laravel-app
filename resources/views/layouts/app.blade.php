<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>@yield ('title', 'Laravel APP')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}" />

    @stack ('styles')
</head>
<body>
    <header>
        <nav>
            <a href="/">Главная</a>
            <a href="/about">О нас</a>
            <a href="/contacts">Контакты</a>
            <a href="/signin">Регистрация</a>
            <a href="/articles">Статьи</a>
        </nav>
    </header>
    <main>
        @yield ('content')
    </main>
    <footer>
        <h2>Якунин Егор Андреевич 251-321</h2>
    </footer>
</body>
</html>
