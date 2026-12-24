<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Новая статья</title>
</head>
<body>
    <h1>Добавлена новая статья</h1>
    <p><strong>Название:</strong> {{ $article->title }}</p>
    <div>
        {{ $article->content }}
    </div>
</body>
</html>
